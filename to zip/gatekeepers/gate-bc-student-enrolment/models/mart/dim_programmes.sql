{{ config(materialized='table') }}

select distinct
    md5(programme_code) as programme_key,
    programme_code,
    programme_name,
    start_date,
    credits
from {{ ref('int_enrolments') }}
