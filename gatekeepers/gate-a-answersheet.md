# Gate A — Answer Sheet

## Instructions

* Areas marked `<insert here>` are where you write your answers.
* Areas marked `![screenshot]` are where you paste screenshots.
* **Tip — pasting screenshots:** Use the [Paste Image](https://marketplace.visualstudio.com/items?itemName=mushan.vscode-paste-image) VS Code extension (Built into container).
* **Tip — export to PDF:** Use the [Markdown PDF](https://marketplace.visualstudio.com/items?itemName=yzane.markdown-pdf) VS Code extension. Export and submit the PDF to Brightspace (Built into container).

---

## Student Info

**Name:** `Tim Veldhuis`
**Class:** `Herkanser`
**Teacher:** `Melanie Bonnes`

---

# Part 1 — Pizza Normalization

**Exercise:** `student-preload → gatekeepers/gate-a-pizza`

---

## Improved ERD

Design your improved schema in [dbdiagram.io](https://dbdiagram.io/) starting from the provided `pizza.dbml`.

<!-- Table pizza_sales {
  order_details_id integer
  order_id integer
  pizza_id varchar
  quantity integer
  order_date date
  order_time time
  unit_price numeric
  total_price numeric
  pizza_size varchar
  pizza_category varchar
  pizza_ingredients text
  pizza_name varchar
}

Table order {
  order_id serial PK
  order_time datetime
  total_price numeric
  pizza_order_id FK
  pizza_quantity integer
}

Table pizza {
  pizza_id serial PK
  size integer
  name varchar
  unit_price numeric
  pizza_category_id FK
  pizza_ingredient_id FK
  
}

Table pizza_order {
  pizza_id FK [PK, ref:> pizza.pizza_id]
  order_id FK [PK, ref:> order.order_id] 
}

Table pizza_category {
  pizza_id FK [PK, ref:> pizza.pizza_id]
  category_id FK [PK, ref:> category.category_id]
}

Table ingredient {
  ingredient_id serial PK
}

Table pizza_ingredient {
  ingredient_id FK [PK, ref:> ingredient.ingredient_id]
  pizza_id FK [PK, ref:> pizza.pizza_id]
}

Table category {
  category_id serial PK
} -->




**Screenshot of your improved ERD:**

![alt text](image.png)

---

## Justification

Explain your design choices in your  **own words** . For each change you made, answer:

* What did you change?
* Why did you change it? (What problem does it solve?)

`Ik gekeken naar de hoofdtabel die we hebben gekregen en hoe ik die kan verdelen in verschillende tabellen. Het leek mij logisch om een aparte ingredient en category tabel te maken die vervolgens via een koppeltabel koppelen met pizza. Hierdoor kan pizza meerdere categoriën en ingrediënten hebben, dit kon eerst niet. Daarnaast heb ik ook een koppeltabel tussen pizza en order zodat een order meerdere pizza's ondersteund.`

---

# Part 2 — StackExchange Optimization

**Exercise:** `student-preload → gatekeepers/gate-a-stackexchange`

---

## Part 2.1 — Baseline Performance

### Query 1 — Search

Find questions or answers that mention the word `postgres` in the title or body.

**SQL:**

```sql
SELECT * FROM Posts 
WHERE title GLOB '*postgres*' 
   OR body GLOB '*postgres*';
```

**Explanation (in your own words):**
`Ik doe hier simpelweg een select * om alles te halen van Posts. Daarna filter ik met GLOB om case sensitive te zijn naar title en body waar "postgres" dan in aanwezig moet zijn.`

**Screenshot — Query Plan:**
![alt text](image-5.png)

**Screenshot — First 3 Records:**
![alt text](image-4.png)

---

### Query 2 — Questions Overview

Show all questions sorted by date descending, including the first 200 characters of the content, the number of answers, and the username of the author.

**SQL:**

```sql
SELECT 
    p.creationdate, 
    SUBSTR(p.body, 1, 200) AS content, 
    (SELECT COUNT(*) FROM posts a WHERE a.parentid = p.id AND a.posttypeid = 2) AS number_of_answers, 
    u.displayname
FROM posts p
JOIN users u ON p.owneruserid = u.id
WHERE p.posttypeid = 1
ORDER BY p.creationdate DESC;
```

**Explanation (in your own words):**
`Hier select ik de benodigde tabellen zoals creationdate om op te ordenen en u.displayname om de usernaam te tonen. De user haal ik op met een join op de users tabel. Ik gebruik een substring om de eerste 200 characters van de content te filteren en een subquery met een count om het aantal antwoorden op de vraag te weergeven als number_of_answers`

**Screenshot — Query Plan:**
![alt text](image-7.png)

**Screenshot — First 3 Records:**
![alt text](image-6.png)

---

### Query 3 — Insert Answer

Insert a new answer for an existing question.

**SQL:**

```sql
INSERT INTO posts (posttypeid, parentid, owneruserid, body, creationdate)
VALUES (2, 229560, 15778, 'Test', '2026-05-07 15:30:00');

SELECT * from Posts
WHERE parentid == 229560
```

**Explanation (in your own words):**
`Ik heb een simpele insert gedaan op een specifiek ID met een aantal velden, ik heb niet alle velden gevuld dus sommige waarden zijn null. Daarnaa heb ik gekeken of mijn answer met typeid 2 (van answer) ook echt is toegevoegd op question id 229560`

**Screenshot — Query Plan (if applicable):**
![screenshot]

---

## Part 2.2 — Optimize

### Indexes

**SQL to create indexes:**

```sql
--  Query 1
CREATE INDEX idx_posts_title ON posts(title);
CREATE INDEX idx_posts_body ON posts(body);

-- voor Query 2
CREATE INDEX idx_posts_creationdate ON posts(creationdate);
CREATE INDEX idx_posts_posttypeid ON posts(posttypeid);

-- Query 2 & 3
CREATE INDEX idx_posts_parentid ON posts(parentid);
CREATE INDEX idx_posts_owneruserid ON posts(owneruserid);
```

**Explanation — why these columns, why these index types:**
`In query 1 gebruiken we GLOB om te zoeken, zonder index moet sql elke letter van elke rij lezen. Een index versnelt het opzoeken van specifieke woorden. In query 2 sorteren we op data, zonder index moet sql eerst alles ophalen en ze dan sorteren, met een index staat het al op volgorde. Bij posttypeid zorgt de index ervoor dat sql gelijk alle answers kan negeren en alleen de vragen uitleest. Bij parentid moest sql eerst voor elke vraag de bijbehorende antwoorden vinden door een index gaat dit veel sneller`

---

### Denormalization & Triggers

**SQL — Alter table (add denormalized column):**

```sql
ALTER TABLE posts ADD COLUMN answer_count_denorm INTEGER DEFAULT 0;
```

**SQL — Populate the new column:**

```sql
UPDATE posts
SET answer_count_denorm = (
    SELECT COUNT(*) FROM posts a 
    WHERE a.parentid = posts.id AND a.posttypeid = 2
)
WHERE posttypeid = 1;
```

**SQL — Trigger(s) to keep it in sync:**

```sql
CREATE TRIGGER trg_update_answer_count_after_insert
AFTER INSERT ON posts WHEN NEW.posttypeid = 2
BEGIN
    UPDATE posts 
    SET answer_count_denorm = answer_count_denorm + 1
    WHERE id = NEW.parentid;
END;
```

**Explanation — what you denormalized and why:**
`Ik heb de aantal antwoorden per vraag subquery gedenormaliseerd. In plaats van dat die telkens die opnieuw berekend bestaat de tabel nu al met de waardes. Query 2 was erg traag omdat die telkens de hele tabel moest doorzoeken om de antwoorden van een vraag te tellen. Ik heb bij deze denormalisatie nog geen triggers voor DELETE en UPDATE gedaan wat in de praktijk wel de bedoeling is.`

---

## Part 2.3 — Compare Results

### Query 1 — Search (Optimized)

**SQL:**

```sql
SELECT * FROM Posts 
WHERE title GLOB '*postgres*' 
   OR body GLOB '*postgres*';
```

**Explanation — what changed and what impact did it have:**
`De sqlcode is hetzelfde maar door de indexes hoeft sql niet elke rij in de tabel te scannen. De impact is een snellere zoektijd`

**Screenshot — Query Plan:**
![alt text](image-8.png)

**Screenshot — First 3 Records:**
![alt text](image-9.png)

---

### Query 2 — Questions Overview (Optimized)

**SQL:**

```sql
EXPLAIN QUERY PLAN
SELECT 
    p.creationdate, 
    SUBSTR(p.body, 1, 200) AS content, 
    p.answer_count_denorm,
    u.displayname
FROM posts p
JOIN users u ON p.owneruserid = u.id
WHERE p.posttypeid = 1
ORDER BY p.creationdate DESC;
```

**Explanation — what changed and what impact did it have:**
`Er wordt nu geen heel nieuwe tabel meer gemaakt die voor alle vragen kijkt hoeveel antwoorden er zijn. Daardoor is de query veel sneller geworden. De tabel bestaat al zoals we in de denormalisatie hebben gedaan. In de query plan is me wel opgevallen dat er nogsteeds een aparte tree wordt gemaakt voor de order by wat ik eigenlijk wou voorkomen. Ik heb het idee dat dit is omdat hij de index van owneruseid gebruikt en niet tegelijkertijd de creationdate index kan gebruiken. Ik denk dat dit op te lossen is door een samengestelde index te maken.`

**Screenshot — Query Plan:**
![alt text](image-10.png)

**Screenshot — First 3 Records:**
![alt text](image-11.png)

---

### Query 3 — Insert Answer (Optimized)

**SQL:**

```sql
INSERT INTO posts (posttypeid, parentid, owneruserid, body, creationdate)
VALUES (2, 329409, 15778, 'Test antwoord', '2026-05-07 15:30:00');

SELECT id, answer_count_denorm 
FROM posts 
WHERE id = 329409;
```

**Explanation — what changed and what impact did it have:**
`Er is niet veel veranderd aan de query maar door de trigger wordt het aantal antwoorden geupdate in de bijbehorende nieuwe gedenormaliseerde tabel. In de screenshots kan je zien dat na het inserten de tabel answer_count_denorm ook geupdate wordt door de trigger.`

**Screenshot — Query Plan:**
```
Niet van toepassing
```

**Screenshot — First 3 Records:**
![alt text](image-12.png)
![alt text](image-13.png)
![alt text](image-14.png)