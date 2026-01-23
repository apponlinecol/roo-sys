-- Active: 1743203822638@@127.0.0.1@3306@apponlin_roo
/* INSERT INTO `references` ( ref, product, name_product, description, category, size, color, price1, available, user_id, user_name )
WITH base AS (
    SELECT e.ref, e.product, e.name_product, e.description, e.size, e.color, e.stock, ts.code AS size_code, tc.code AS color_code, e.price1
    FROM references_excel e
    LEFT JOIN tags ts ON ts.name = e.size AND ts.type = 'size'
    LEFT JOIN tags tc ON tc.name = e.color AND tc.type = 'color'
),
agg_available AS (
    SELECT ref, size, color, SUM(stock) AS qty, CONCAT(ref, color_code, size_code) AS barCode
    FROM base
    GROUP BY ref, size, color, color_code, size_code
),
agg_sizes_colors AS (
    SELECT ref, price1, MAX(product) AS product, MAX(name_product) AS name_product, MAX(description)  AS description, JSON_ARRAYAGG(DISTINCT size) AS sizes, JSON_ARRAYAGG(DISTINCT color) AS colors
    FROM base
    GROUP BY ref
),
agg_available_json AS (
    SELECT ref, JSON_ARRAYAGG( JSON_OBJECT( 'size', size, 'color', color, 'qty', qty, 'barCode', barCode ) ) AS available
    FROM agg_available
    GROUP BY ref
)
SELECT sc.ref, sc.product, sc.name_product, sc.description, 7 as category, sc.sizes, sc.colors, sc.price1, av.available, 1 AS user_id, 'software enginner' AS user_name
FROM agg_sizes_colors sc
LEFT JOIN agg_available_json av ON av.ref = sc.ref
; */




INSERT INTO `references` ( ref, product, name_product, description, price1, category, size, color, available, stock, user_id, user_name )
SELECT  
    sc.ref, 
    sc.product, 
    sc.name_product, 
    sc.description, 
    sc.price1,
    7, 
    CAST(JSON_ARRAYAGG(DISTINCT sc.size) AS CHAR) AS sizes,
    CAST(JSON_ARRAYAGG(DISTINCT sc.color) AS CHAR) AS colors,
    CAST(JSON_ARRAYAGG(
        JSON_OBJECT(
            'size', CAST(sc.size AS CHAR),
            'color', CAST(sc.color AS CHAR),
            'qty', sc.qty,
            'barCode', CAST(sc.barCode AS CHAR)
        )
    ) AS CHAR) AS available,
    SUM(sc.qty) AS stock, 
    1, 
    'software enginner'
FROM (
    SELECT 
        CAST(e.ref AS CHAR) AS ref,
        MAX(e.product) AS product,
        MAX(e.name_product) AS name_product,
        MAX(e.description) AS description,
        MAX(e.price1) AS price1,
        MAX(e.category) AS category,
        CAST(e.size AS CHAR) AS size,
        CAST(e.color AS CHAR) AS color,
        SUM(e.stock) AS qty,
        CONCAT(
            CAST(e.ref AS CHAR),
            IFNULL(CAST(tc.code AS CHAR), ''),
            IFNULL(CAST(ts.code AS CHAR), '')
        ) AS barCode
    FROM references_excel e
    LEFT JOIN tags ts ON ts.name = CAST(e.size AS CHAR) AND ts.type = 'size'
    LEFT JOIN tags tc ON tc.name = CAST(e.color AS CHAR) AND tc.type = 'color'
    GROUP BY e.ref, e.size, e.color, tc.code, ts.code
) sc
GROUP BY sc.ref;
;









INSERT INTO storages (terminal_id, terminal_name, idr, ref, product, size, color, upc, quantity)
SELECT 0, 'bodega', r.id, r.ref, r.product, jt.size, jt.color, jt.barCode, jt.qty
FROM `references` r
JOIN JSON_TABLE(
    r.available,
    "$[*]" COLUMNS(
        size VARCHAR(50) PATH "$.size",
        color VARCHAR(50) PATH "$.color",
        qty DECIMAL(10,2) PATH "$.qty",
        barCode VARCHAR(100) PATH "$.barCode"
    )
) AS jt
WHERE JSON_VALID(r.available) = 1;
