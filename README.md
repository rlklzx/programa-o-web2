# GameLoc — Sistema de Locação de Jogos

Projeto acadêmico baseado na organização do `locadora-main` fornecido, adaptado para PHP orientado a objetos, padrão DAO, MySQLi e Bootstrap.

## Instalação no XAMPP
1. Copie a pasta `GameLoc` para `C:\xampp\htdocs\`.
2. Inicie Apache e MySQL no XAMPP.
3. Abra o phpMyAdmin e importe `config/bd/gameloc.sql`.
4. Confira host, usuário e senha em `config/BD.php` (padrão `localhost`, `root`, senha vazia).
5. Abra `http://localhost/GameLoc/`.

## Ordem recomendada
1. Plataformas; 2. Jogos; 3. Exemplares; 4. Clientes; 5. Locações.

## Regras
- Exemplares têm código único e só podem ser alugados quando disponíveis.
- Uma locação pode ter vários exemplares, usando transação no banco.
- Devolver libera todos os exemplares daquela locação.
- Locações abertas após a data prevista são marcadas como atrasadas.
- Exclusões de registros referenciados podem ser bloqueadas por integridade referencial.

## Tecnologias e limites
PHP 8+, MySQLi, MySQL/MariaDB e Bootstrap local. Projeto didático, sem login, pagamentos ou multas. A execução com Apache e MySQL deve ser testada no ambiente XAMPP do usuário.
