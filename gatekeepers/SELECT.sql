SELECT 
    p.creationdate, 
    SUBSTR(p.body, 1, 200) AS content, 
    (SELECT COUNT(*) FROM posts a WHERE a.parentid = p.id AND a.posttypeid = 2) AS number_of_answers, 
    u.displayname
FROM posts p
JOIN users u ON p.owneruserid = u.id
WHERE p.posttypeid = 1
ORDER BY p.creationdate DESC;