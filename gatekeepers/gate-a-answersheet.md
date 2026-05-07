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
<insert SQL here>
```

**Explanation (in your own words):**
`<insert here>`

**Screenshot — Query Plan:**
![screenshot]

**Screenshot — First 3 Records:**
![screenshot]

---

### Query 2 — Questions Overview

Show all questions sorted by date descending, including the first 200 characters of the content, the number of answers, and the username of the author.

**SQL:**

```sql
<insert SQL here>
```

**Explanation (in your own words):**
`<insert here>`

**Screenshot — Query Plan:**
![screenshot]

**Screenshot — First 3 Records:**
![screenshot]

---

### Query 3 — Insert Answer

Insert a new answer for an existing question.

**SQL:**

```sql
<insert SQL here>
```

**Explanation (in your own words):**
`<insert here>`

**Screenshot — Query Plan (if applicable):**
![screenshot]

---

## Part 2.2 — Optimize

### Indexes

**SQL to create indexes:**

```sql
<insert SQL here>
```

**Explanation — why these columns, why these index types:**
`<insert here>`

---

### Denormalization & Triggers

**SQL — Alter table (add denormalized column):**

```sql
<insert SQL here>
```

**SQL — Populate the new column:**

```sql
<insert SQL here>
```

**SQL — Trigger(s) to keep it in sync:**

```sql
<insert SQL here>
```

**Explanation — what you denormalized and why:**
`<insert here>`

---

## Part 2.3 — Compare Results

### Query 1 — Search (Optimized)

**SQL:**

```sql
<insert optimized SQL here>
```

**Explanation — what changed and what impact did it have:**
`<insert here>`

**Screenshot — Query Plan:**
![screenshot]

**Screenshot — First 3 Records:**
![screenshot]

---

### Query 2 — Questions Overview (Optimized)

**SQL:**

```sql
<insert optimized SQL here>
```

**Explanation — what changed and what impact did it have:**
`<insert here>`

**Screenshot — Query Plan:**
![screenshot]

**Screenshot — First 3 Records:**
![screenshot]

---

### Query 3 — Insert Answer (Optimized)

**SQL:**

```sql
<insert optimized SQL here>
```

**Explanation — what changed and what impact did it have:**
`<insert here>`

**Screenshot — Query Plan:**
![screenshot]

**Screenshot — First 3 Records:**
![screenshot]
