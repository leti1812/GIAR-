# GIAR - Sistema de Login (Exemplo Seguro)

## 1) Estrutura criada

- `config.php`: configuração do banco + funções de sessão e conexão.
- `login.php`: tela de login (frontend).
- `validar_login.php`: valida login no backend.
- `area.php`: área protegida do usuário.
- `logout.php`: encerra a sessão corretamente.

## 2) SQL mínimo da tabela de usuários

```sql
CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## 3) Como salvar senha criptografada

No cadastro de usuário, **nunca** salve senha em texto puro:

```php
$senhaHash = password_hash($senhaDigitada, PASSWORD_DEFAULT);
```

Depois, salve `$senhaHash` na coluna `senha`.

## 4) Fluxo do login

1. Usuário envia e-mail e senha em `login.php`.
2. `validar_login.php` valida os dados.
3. Busca o usuário com `prepare` (evita SQL Injection).
4. Compara a senha com `password_verify`.
5. Se estiver ok, cria sessão do usuário e redireciona para `area.php`.
6. `logout.php` destrói sessão e volta para `login.php`.

## 5) Próximas melhorias recomendadas

- Adicionar proteção CSRF em formulários.
- Limitar tentativas de login por IP/usuário.
- Implementar recuperação de senha por e-mail.
- Ativar HTTPS em produção.
- Separar CSS em arquivo próprio (`assets/css/login.css`).
