{{ config(materialized='table') }}

select distinct
	cast(strftime(date_trunc('month', enrolment_date), '%Y%m') as integer) as month_key,
	cast(date_trunc('month', enrolment_date) as date) as month_start_date,
	extract(year from date_trunc('month', enrolment_date)) as calendar_year,
	extract(month from date_trunc('month', enrolment_date)) as month_number,
	strftime(date_trunc('month', enrolment_date), '%B') as month_name
from {{ ref('int_enrolments') }}

