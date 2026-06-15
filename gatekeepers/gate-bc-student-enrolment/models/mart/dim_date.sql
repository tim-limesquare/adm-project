{{ config(materialized='table') }}

select distinct
	cast(strftime(enrolment_date, '%Y%m%d') as integer) as date_key,
	enrolment_date as calendar_date,
	extract(year from enrolment_date) as calendar_year,
	extract(month from enrolment_date) as month_number,
	strftime(enrolment_date, '%B') as month_name,
	extract(day from enrolment_date) as day_of_month
from {{ ref('int_enrolments') }}

