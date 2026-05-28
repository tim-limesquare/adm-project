WITH raw_breeds as (
    SELECT 
        breed, 
        "group" as breed_group, 
        "size" as breed_size, 
        "weight" as breed_weight, 
        height, 
        longevity as lifespan_years, 
        purchase_price
    FROM {{ source('raw', 'breeds') }}
)

SELECT 
    lower(breed) as breed_name,
    lower(breed_group) as breed_group,
    lower(breed_size) as size_category,
    cast(nullif(replace(cast(breed_weight as varchar), ',', '.'), 'NA') as float) as weight_kg,
    cast(nullif(replace(cast(height as varchar), ',', '.'), 'NA') as float) as height_cm,
    cast(nullif(replace(cast(lifespan_years as varchar), ',', '.'), 'NA') as float) as lifespan_years,
    cast(nullif(replace(cast(purchase_price as varchar), ',', '.'), 'NA') as float) as purchase_price
FROM raw_breeds