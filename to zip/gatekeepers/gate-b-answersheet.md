# Gate B — Answer Sheet

## Instructions

* Areas marked `<insert here>` are where you write your answers.
* Areas marked `![screenshot]` are where you paste screenshots.
* **Tip — pasting screenshots:** Use the [Paste Image](https://marketplace.visualstudio.com/items?itemName=mushan.vscode-paste-image) VS Code extension (Built into container).
* **Tip — export to PDF:** Use the [Markdown PDF](https://marketplace.visualstudio.com/items?itemName=yzane.markdown-pdf) VS Code extension. Export and submit the PDF to Brightspace (Built into container).
* **Gate B requires both sections below to be complete before your sign-off conversation.**

---

## Student Info

**Name:** `Tim Veldhuis`
**Class:** `Herkanser`
**Teacher:** `Melanie Bonnes`

---

# Part 1 — Dogs: Trustworthy Staging Data

**Exercise:** `student-preload → gatekeepers/gate-b-dogs`

---

## 1.1 — Source Configuration

Describe what you added to `sources.yml` to register the `breeds` table.

**What you added (paste relevant section of sources.yml):**

```yaml
- name: raw
    database: dogs
    schema: main
    tables:
      - name: breeds
        description: "Raw table with information about dog breeds"
```

---

## 1.2 — Staging Model

**File created:** `models/staging/stg_dogs.sql`

Paste your completed staging model below:

```sql
WITH raw_breeds as (
    SELECT 
        breed, 
        "group" as breed_group, 
        "size" as breed_size, 
        "weight" as breed_weight, 
        height, 
        longevity as lifespan_years, 
        purchase_price
    FROM {{source('raw', 'breeds')}}
)

SELECT 
    lower(breed) as breed_name,
    lower(breed_group) as breed_group,
    lower(breed_size) as size_category,
    cast(nullif(breed_weight, 'NA') as float) as weight_kg,
    cast(nullif(height, 'NA') as float) as height_cm,
    cast(nullif(lifespan_years, 'NA') as float) as lifespan_years,
    cast(nullif(purchase_price, 'NA') as float) as purchase_price
FROM raw_breeds
```

**Explain your key decisions (in your own words):**

* What columns did you rename or standardise, and why?
```
Ik heb ervoor gekozen om group, size en weight een breed_ prefix te geven omdat dit allemaal woorden zijn die door SQL worden gebruikt, zo voorkom ik fouten in toekomstige queries.

breed is ook breed_name geworden om overeen te komen met de naamgeving van steve

Als laatst heb ik ook de strings lowercased gemaakt zodat dit makkelijker te verwerken is later.
```
* Were any columns removed or cast to a different type? Why?
```
 Alle getal like kolommen heb ik gecast naar een float, in csv is dit als tekst erin gezet maar we hebben numerieke waarden nodig voor latere analyse/verwerking. En als de waarde NA is moet er 100% een null waarde in de database komen.

 Ik heb score, ailments, grooming, children en repetition verwijderd omdat deze niet nodig zijn voor de belangrijkste gegevens van een ras. Hierdoor hou je focus op de tabellen die je later nodig zal hebben en kan je onnodige tabellen weglaten.
```



---

## 1.3 — Data Quality Tests

**Paste the relevant section of `schema.yml` covering `stg_dogs`:**

```yaml
- name: stg_breeds
    description: "Staging model voor hondenrassen"
    docs:
      node_color: "maroon"
    columns:
      - name: breed_name
        description: "De naam van het hondenras (lowercase)."
        data_type: "STRING"
        tests:
          - unique:
              config:
                severity: error
          - not_null:
              config:
                severity: error

      - name: size_category
        description: "De grootte categorie van het ras (small, medium, large)."
        data_type: "STRING"
        tests:
          - accepted_values:
              values: ['small', 'medium', 'large']
              config:
                severity: warn
      - name: weight_kg
        description: "Gemiddeld gewicht van het ras in kilogram."
        data_type: "FLOAT"

      - name: height_cm
        description: "Gemiddelde hoogte van het ras in centimeters."
        data_type: "FLOAT"

      - name: lifespan_years
        description: "Gemiddelde levensverwachting in jaren."
        data_type: "FLOAT"

      - name: purchase_price
        description: "Gemiddelde aanschafprijs van een puppy."
        data_type: "FLOAT"

```

**Test severity choice:**

Which test did you configure with an explicit severity (`error` or `warn`)?

`accepted_values op size_category en unique en not_null op breed_name`

**Why did you choose that severity for that test?**

`Ik heb bij size_category ervoor gekozen om de accepted_values op warn te zetten omdat het de database nog wel juist laat werken, de data die erin staat kan alleen foutief zijn daarom is het een warning. Voor breed_name is het wel belangrijk dat de naam uniek is en niet null is. Deze zijn belangrijk voor de werking van de database.`

**What kind of data issue does it represent?**

`Inaccurate data voor accepted_values en incomplete data / Duplicate data voor breed_name`

---

## 1.4 — Custom SQL Test

**File created:** `tests/tst.realistic_weight.sql`

**Paste your custom test SQL:**

```sql
{{ config(severity='warn') }}

SELECT *
FROM {{ ref('stg_breeds') }}
WHERE weight_kg < 1 
   OR weight_kg > 100
```

**Which rule from `data_dictionary.md` does this test validate?**

`De regel bij kolom weight, die zegt dat het tussen 1 en 100 moet zijn`

**What does a returned row mean (i.e. what counts as invalid)?**

`Een returned row betekent dat er een record in de tabel staat met een waarde die onrealistisch is, lager dan 1 of hoger dan 100. Dit is een foutmelding.`

---

## 1.5 — Handling Failing Tests

Did any tests fail or warn when you ran `dbt test`?

`yes`

**If yes — what failed, and what did you decide to do about it?**

`Hieronder zie je de eerste errors die ik heb gekregen. Dit zijn typfouten die makkelijk op te lossen zijn. breeders_name moet breeder_name worden. Ook heb ik een fout in mijn test, ik probeer te casten naar een float maar de csv bevat kommagetallen. We moeten , eerst vervangen naar .`

`Hierna heb ik ook nog andere foutmeldingen gekregen wat fouten in de code waren. Ik heb mijn numerieke waarden eerst naar varchar gecast en daarna naar komma getallen. Ook heb ik accepted_values naar arguments gezet omdat ik een deprecated melding kreeg.`
```
Failure in test not_null_stg_breeders_breeders_name (models/staging/schema.yml)
11:48:09    Runtime Error in test not_null_stg_breeders_breeders_name (models/staging/schema.yml)
  Binder Error: Referenced column "breeders_name" not found in FROM clause!
  Candidate bindings: "breeder_name", "breeder_email", "breeder_id", "distance_from_purchaser"
  
  LINE 19: where breeders_name is null
                 ^
11:48:09  
11:48:09    compiled code at target/compiled/dogs/models/staging/schema.yml/not_null_stg_breeders_breeders_name.sql
11:48:09  
11:48:09  Failure in test tst_realistic_weight (tests/tst_realistic_weight.sql)
11:48:09    Runtime Error in test tst_realistic_weight (tests/tst_realistic_weight.sql)
  Conversion Error: Could not convert string '10,15' to FLOAT
11:48:09  
11:48:09    compiled code at target/compiled/dogs/tests/tst_realistic_weight.sql
11:48:09  
11:48:09  Failure in test unique_stg_breeders_breeders_name (models/staging/schema.yml)
11:48:09    Runtime Error in test unique_stg_breeders_breeders_name (models/staging/schema.yml)
  Binder Error: Referenced column "breeders_name" not found in FROM clause!
  Candidate bindings: "breeder_name", "breeder_email", "breeder_id", "distance_from_purchaser"
  
  LINE 20: where breeders_name is not null
                 ^
11:48:09  
11:48:09    compiled code at target/compiled/dogs/models/staging/schema.yml/unique_stg_breeders_breeders_name.sql
11:48:09  
11:48:09  Done. PASS=1 WARN=0 ERROR=3 SKIP=0 NO-OP=0 TOTAL=4
```

`Hierna zijn al mijn test geslaagd behalve 1 warning bij realistic_weight. De warning is  Warning in test tst_realistic_weight (tests/tst_realistic_weight.sql)
12:10:43  Got 1 result, configured to warn if != 0 Dit zou ik moeten oplossen door de waarde in de database op te zoeken die hoger of lager is dan 1/100.`

---

## 1.6 — Documentation

**Screenshot — dbt docs showing stg_dogs model, tests visible, and lineage from source → staging:**

![alt text](image-15.png)

---

## 1.7 — dbt Run Result

**Screenshot — terminal output of `dbt run` succeeding:**

![alt text](image-16.png)

---

# Part 2 — Student Enrolment: Phase 2 (Intermediate Model)

**Exercise:** `student-preload → gatekeepers/gate-bc-student-enrolment`

---

## 2.1 — Analytical Question

**Your analytical question:**

`Wanneer is een inschrijving per opleiding vroeg/ tijdig/normaal of laat?`

**Justification — why is this question aligned with the user story?**

`Met deze vraag kunnen we een logische analyse maken over de verdeling van wanneer studenten zich inschrijven. Hierdoor wordt het duidelijk wanneer studenten zich te laat inschrijven wat leidt tot een overschot`

---

## 2.2 — Foundation

**Staging models required:**

`stg_student_enrolments en stg_programmes`

**Join key used to combine them:**

`programme_code`

**Base fields carried forward:**

`student_id, enrolment_date, start_date, programme_code, enrolment_status, programme_name, credits`

---

## 2.3 — Added Fields

For each added field, complete the table below:

| Field name            | Type (Calculated / Categorical) | How it is derived or defined                                 | Why it is needed  |
| --------------------- | ------------------------------- | ------------------------------------------------------------ | ----------------- |
| `days_before_start` | Calculated                      | `start_date - enrolment_date`                              | `Dit veld is nodig omdat we hiermee kunnen meten of een student vroeg, op tijd of te laat is` |
| `enrolment_period`  | Categorical                     | early / on_time / late — derived from `days_before_start` | `Dit veld is nodig zodat de coordinator een filter heeft in het dashboard.` |

Add any additional fields you chose to include:

| Field name   | Type         | How derived  | Why needed   |
| ------------ | ------------ | ------------ | ------------ |
| `is_active_enrolment` | `Categorical` | `CASE WHEN enrolment_status = 'active' THEN 1 ELSE 0 END` | `Hiermee kunnen we actieve inschrijvingen scheiden van geannuleerde inschrijvingen` |

---

## 2.4 — Intermediate Model Design (DBML)

**Screenshot of your `int_enrolments` DBML diagram (from dbdiagram.io or VS Code extension):**

![alt text](image-17.png)

---

## 2.5 — Implementation

**File created:** `models/intermediate/int_enrolments.sql`

**Screenshot — `dbt run` succeeding with `int_enrolments` built:**

![alt text](image-18.png)
