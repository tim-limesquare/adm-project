{{ config(materialized='table') }}

select distinct
	md5(enrolment_period) as enrolment_period_key,
	enrolment_period
from {{ ref('int_enrolments') }}

