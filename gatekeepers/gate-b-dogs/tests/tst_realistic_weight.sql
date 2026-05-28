{{ config(severity='warn') }}

SELECT *
FROM {{ ref('stg_breeds') }}
WHERE weight_kg < 1 
   OR weight_kg > 100