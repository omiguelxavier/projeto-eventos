# Banner Dinâmico + Cronograma de Eventos (PHP + MySQL)

Projeto que implementa:

1. **Painel de administração** para cadastrar eventos (nome, data, hora, local, descrição) salvos em MySQL.
2. **Banner Dinâmico** que exibe automaticamente o próximo evento agendado, com contagem regressiva em tempo real e atualização automática quando o evento expira.
3. **Cronograma** com todos os eventos futuros em tabela responsiva.
4. **API `/api/eventos.php`** que retorna os eventos em JSON, simulando uma base de dados externa.
5. **Sistema de permissões**: `admin` (CRUD completo) e `visitante` (somente leitura).

---

## Estrutura de arquivos

```
projeto-eventos/
├── database.sql                  # script de criação do banco
├── setup_admin.php                # cria o usuário admin inicial (rodar 1x)
├── index.php                      # página pública: banner + cronograma
├── api/
│   └── eventos.php                # rota JSON (GET /api/eventos.php)
├── admin/
│   ├── login.php
│   ├── logout.php
│   ├── dashboard.php               # listagem (admin e visitante logado)
│   ├── evento_form.php             # criar/editar (somente admin)
│   └── evento_excluir.php          # excluir (somente admin)
├── includes/
│   ├── config.php                  # credenciais do banco (gerado a partir do .example)
│   ├── config.example.php
│   ├── db.php                      # conexão PDO
│   ├── auth.php                    # sessão e permissões
│   └── eventos.php                 # consultas e regras de negócio
└── assets/
    ├── css/style.css
    └── js/banner.js                # contagem regressiva + auto-refresh do banner
```

---

## Instalação

### 1. Banco de dados

Importe o script SQL:

```bash
mysql -u root -p < database.sql
```

Isso cria o banco `eventos_db`, a tabela `eventos` (com 3 eventos de exemplo) e a tabela `usuarios`.

### 2. Configurar a conexão

Edite `includes/config.php` com as credenciais do seu MySQL:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'eventos_db');
define('DB_USER', 'root');
define('DB_PASS', 'sua_senha');
```

### 3. Criar o usuário admin

Acesse `setup_admin.php` pelo navegador (ou via `php setup_admin.php` no terminal) **uma única vez**.
Isso cria o login:

- usuário: `admin`
- senha: `admin123`

> Altere a senha em `setup_admin.php` antes de rodar, ou troque depois direto no banco usando `password_hash()`.
> Após criar o admin, **apague o arquivo `setup_admin.php`** por segurança.

### 4. (Opcional) Criar um usuário visitante logado

Visitantes não-logados já conseguem ver o banner e o cronograma normalmente em `index.php`.
Se quiser um usuário "visitante" com login (acesso de leitura ao painel `admin/dashboard.php`, sem botões de editar/excluir), insira no banco:

```sql
INSERT INTO usuarios (usuario, senha, tipo)
VALUES ('visitante', '<hash gerado com password_hash()>', 'visitante');
```

### 5. Rodar o servidor

Com PHP embutido (desenvolvimento):

```bash
php -S localhost:8000
```

Acesse `http://localhost:8000/index.php`.

---

## Permissões

| Ação                              | Visitante (sem login) | Visitante (logado) | Admin |
|-----------------------------------|------------------------|----------------------|-------|
| Ver banner e cronograma           | ✅                     | ✅                   | ✅    |
| Consultar API `/api/eventos.php`  | ✅                     | ✅                   | ✅    |
| Ver painel `admin/dashboard.php`  | ❌                     | ✅ (somente leitura) | ✅    |
| Cadastrar / editar / excluir evento | ❌                   | ❌                   | ✅    |

A verificação é feita em `includes/auth.php` (`exigirLogin()` e `exigirAdmin()`), aplicada no topo de cada página administrativa.

---

## API `/api/eventos.php`

- `GET /api/eventos.php` → retorna todos os eventos futuros.
- `GET /api/eventos.php?proximo=1` → retorna apenas o próximo evento agendado.

Exemplo de resposta:

```json
{
    "sucesso": true,
    "total": 2,
    "eventos": [
        {
            "id": "1",
            "nome": "Workshop de PHP e MySQL",
            "data_evento": "2026-07-10",
            "hora_evento": "14:00:00",
            "local": "Auditório Central",
            "descricao": "Workshop prático sobre desenvolvimento back-end com PHP e MySQL."
        }
    ]
}
```

O JavaScript do banner (`assets/js/banner.js`) consome essa rota a cada 60 segundos para detectar
automaticamente quando o próximo evento muda, sem precisar recarregar manualmente a página.

---

## Possíveis melhorias futuras

- Paginação no cronograma para grandes volumes de eventos.
- Upload de imagem/banner personalizado por evento.
- Filtro por categoria/local na API e no cronograma.
- Endpoint POST na API para cadastro remoto de eventos (autenticado por token).
