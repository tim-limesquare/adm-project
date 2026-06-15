{{ config(materialized='table') }}

with enrolments as (
	select *
	from {{ ref('int_enrolments') }}
)

select
	enrolment_rows.enrolment_id,
	enrolment_rows.student_id,
	programme_dimension.programme_key,
	date_dimension.date_key as enrolment_date_key,
	enrolment_period_dimension.enrolment_period_key,
	enrolment_rows.enrolment_status,
	enrolment_rows.days_before_start,
	1 as enrolment_count,
	case when enrolment_rows.enrolment_period = 'late' then 1 else 0 end as late_enrolment_count,
	case when enrolment_rows.enrolment_status = 'withdrawn' then 1 else 0 end as withdrawn_enrolment_count
from enrolments as enrolment_rows
join {{ ref('dim_programmes') }} as programme_dimension
	on enrolment_rows.programme_code = programme_dimension.programme_code
join {{ ref('dim_date') }} as date_dimension
	on enrolment_rows.enrolment_date = date_dimension.calendar_date
join {{ ref('dim_enrolment_period') }} as enrolment_period_dimension
	on enrolment_rows.enrolment_period = enrolment_period_dimension.enrolment_period

