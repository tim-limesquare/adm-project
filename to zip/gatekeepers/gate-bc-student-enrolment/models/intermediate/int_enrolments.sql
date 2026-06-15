WITH enrolments AS (
    SELECT * FROM {{ ref('stg_student_enrolments') }}
),

programmes AS (
    SELECT * FROM {{ ref('stg_programmes') }}
),

foundation AS (
    SELECT
        e.student_id || '-' || e.programme_code AS enrolment_id,
        e.student_id,
        e.programme_code,
        e.enrolment_date,
        e.enrolment_status,
        p.programme_name,
        p.start_date,
        p.credits
    FROM enrolments e
    JOIN programmes p ON e.programme_code = p.programme_code
),

added_fields AS (
    SELECT
        *, (start_date - enrolment_date) AS days_before_start,
        CASE 
            WHEN enrolment_status = 'active' THEN TRUE 
            ELSE FALSE 
        END AS is_active_enrolment
    FROM foundation
)

SELECT
    *,
    CASE 
        WHEN days_before_start >= 30 THEN 'early'
        WHEN days_before_start >= 0 THEN 'on_time'
        ELSE 'late'
    END AS enrolment_period
FROM added_fields