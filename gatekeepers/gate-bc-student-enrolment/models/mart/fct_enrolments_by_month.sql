{{ config(materialized='table') }}

with enrolments as (
	select *
	from {{ ref('int_enrolments') }}
)

select
	month_dimension.month_key,
	programme_dimension.programme_key,
	count(enrolment_rows.enrolment_id) as enrolment_count,
	sum(case when enrolment_rows.enrolment_period = 'late' then 1 else 0 end) as late_enrolment_count,
	sum(case when enrolment_rows.enrolment_status = 'withdrawn' then 1 else 0 end) as withdrawn_enrolment_count
from enrolments as enrolment_rows
join {{ ref('dim_programmes') }} as programme_dimension
	on enrolment_rows.programme_code = programme_dimension.programme_code
join {{ ref('dim_month') }} as month_dimension
	on cast(date_trunc('month', enrolment_rows.enrolment_date) as date) = month_dimension.month_start_date
group by
	month_dimension.month_key,
	programme_dimension.programme_key

