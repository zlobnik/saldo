-- Примеры аналитических запросов MySQL. Все суммы в копейках.
SET @user_id = 1;
SET @date_from = '2026-12-01';
SET @date_to = '2026-12-31';

-- Остатки счетов без умножения строк при соединении агрегатов.
SELECT a.id, a.name,
 a.opening_balance_minor + COALESCE(o.net,0) + COALESCE(ti.total,0) - COALESCE(tf.total,0) AS balance_minor
FROM accounts a
LEFT JOIN (
 SELECT o.account_id,SUM(CASE WHEN c.type='income' THEN o.amount_minor ELSE -o.amount_minor END) net
 FROM operations o JOIN categories c ON c.id=o.category_id GROUP BY o.account_id
) o ON o.account_id=a.id
LEFT JOIN (SELECT to_account_id,SUM(amount_minor) total FROM transfers GROUP BY to_account_id) ti ON ti.to_account_id=a.id
LEFT JOIN (SELECT from_account_id,SUM(amount_minor) total FROM transfers GROUP BY from_account_id) tf ON tf.from_account_id=a.id
WHERE a.user_id=@user_id ORDER BY a.id;

-- Доходы и расходы за период (переводы не включены).
SELECT c.type,SUM(o.amount_minor) total_minor
FROM operations o JOIN accounts a ON a.id=o.account_id JOIN categories c ON c.id=o.category_id
WHERE a.user_id=@user_id AND o.op_date BETWEEN @date_from AND @date_to GROUP BY c.type;

-- Расходы по категориям.
SELECT c.name,SUM(o.amount_minor) total_minor
FROM operations o JOIN accounts a ON a.id=o.account_id JOIN categories c ON c.id=o.category_id
WHERE a.user_id=@user_id AND c.type='expense' AND o.op_date BETWEEN @date_from AND @date_to
GROUP BY c.id,c.name ORDER BY total_minor DESC;
