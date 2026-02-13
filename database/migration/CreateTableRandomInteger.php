<?php
use PDO;

class CreateTableRandomInteger {
	private $pdo;

	public function __construct($host = 'localhost', $db = 'randomdb', $user = 'randomuser', $pass = 'randompass', $port = 5432) {
		$dsn = "pgsql:host=$host;port=$port;dbname=$db";
		$this->pdo = new PDO($dsn, $user, $pass);
	}

	// Миграция: создание таблицы
	public function up() {
		$sql = "CREATE TABLE IF NOT EXISTS random_integer (
			id SERIAL PRIMARY KEY,
			random_number INTEGER NOT NULL
		);";
		$this->pdo->exec($sql);
		echo "Таблица random_integer создана.\n";
	}

	// Откат миграции: удаление таблицы
	public function down() {
		$sql = "DROP TABLE IF EXISTS random_integer;";
		$this->pdo->exec($sql);
		echo "Таблица random_integer удалена.\n";
	}
}

// Пример использования:
// $migration = new CreateTableRandomInteger();
// $migration->up(); // создать
// $migration->down(); // удалить

