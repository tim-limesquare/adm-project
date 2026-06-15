# Gate C — Answer Sheet

## Instructions

* Areas marked `<insert here>` are where you write your answers.
* Areas marked `![screenshot]` are where you paste screenshots.
* **Tip — pasting screenshots:** Use the [Paste Image](https://marketplace.visualstudio.com/items?itemName=mushan.vscode-paste-image) VS Code extension (Built into container).
* **Tip — export to PDF:** Use the [Markdown PDF](https://marketplace.visualstudio.com/items?itemName=yzane.markdown-pdf) VS Code extension. Export and submit the PDF to Brightspace (Built into container).
* **Gate C sign-off covers Phase 3. Phase 4 (dashboard).**

---

## Student Info

**Name:** `Tim Veldhuis`
**Class:** `Herkanser`
**Teacher:** `Melanie Bonnes`

---

# Phase 3 — Star Model, Implementation

**Exercise:** `student-preload → gatekeepers/gate-bc-student-enrolment`

---

## 3.1 — Grain Definitions

Define the grain for each fact table. Write it as: *"Each row represents one … in one …"*

**Primary grain:**

`Each row represents one student enrolment in one programme on one enrolment date`

**Roll-up grain:**

`Each row represents one programme in one enrolment month`

---

## 3.2 — Metrics Table

Complete the table below for  **each fact table** . Justify why you chose that statistical operation rather than an obvious alternative.

### Primary Grain Fact Table

**Fact table name:** `fct_enrolment_events`

| Metric name  | Source field | Statistical operation | Justification |
| ------------ | ------------ | --------------------- | ------------- |
| `enrolment_count` | `enrolment_id` | `COUNT`          | `Elke rij in deze tabel stelt 1 inschrijving voor. Door enrolment_id te tellen krijg je het totaal aantal inschrijvingen.`  |
| `late_enrolment_count` | `enrolment_period` | `SUM(CASE WHEN enrolment_period = 'late' THEN 1 else 0 END)`          | `Met deze metric kunnen we goed zien hoeveel inschrijvingen te laat zijn.`  |
| `withdrawn_enrolment_count` | `enrolment_status` | `SUM(CASE WHEN enrolment_status = 'withdrawn' THEN 1 ELSE 0 END)` | `Hiermee kunnen we zien hoeveel inschrijvingen later zijn ingetrokken. Dit helpt om het verschil te zien tussen het totaal aantal inschrijvingen en de heoveel inschrijvingen daarvan ingetrokken wordt.` |

### Roll-up Grain Fact Table

**Fact table name:** `fct_enrolments_by_month`

| Metric name  | Source field | Statistical operation | Justification |
| ------------ | ------------ | --------------------- | ------------- |
| `enrolment_count` | `enrolment_id` | `COUNT`          | `Op maandniveau tellen we per opleiding hoeveel inschrijvingen er in totaal waren. Door enrolment_id op te tellen krijg je het totale aantal per maand.`  |
| `late_enrolment_count` | `enrolment_period` | `SUM(CASE WHEN enrolment_period = 'late' THEN 1 else 0 END)`          | `Met deze metric kunnen we zien hoeveel van de inschrijvingen in een maand te laat binnenkwamen. late inschrijvingen geven extra druk op de planning`  |
| `withdrawn_enrolment_count` | `enrolment_status` | `SUM(CASE WHEN enrolment_status = 'withdrawn' THEN 1 ELSE 0 END)`          | `Deze metric laat zien hoeveel inschrijvingen in 1 maand zijn ingetrokken.`  |

---

## 3.3 — Star Model Design (DBML)

**Screenshot of your full star model DBML diagram (fact tables + dimension tables + relationships):**

![alt text](image-19.png)

---

## 3.4 — Implementation

**Files created:**

* `models/mart/dim_*.sql` — list the dimension models you created:

`dim_programmes.sql, dim_date.sql, dim_month.sql, dim_enrolment_period.sql`

* `models/mart/fct_*.sql` — list the fact models you created:

`fct_enrolment_events.sql, fct_enrolments_by_month.sql`

**Screenshot — `dbt run` succeeding with all mart models built:**

![alt text](image-20.png)

---

# Phase 4 — Dashboard Validation

---

## 4.1 — Dashboard Screenshot

**Screenshot of your Metabase dashboard:**

![screenshot]

---

## 4.2 — Grain Interpretation

In your own words, explain how changing the grain affects interpretation.

What does the **primary grain** reveal that the roll-up cannot?

`<insert here>`

What does the **roll-up grain** reveal that the primary grain cannot?

`<insert here>`
