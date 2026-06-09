# 🐳 devtools-env

**Ambiente de desenvolvimento completo em um único comando.**
PHP 8.1 + Apache 2.4 + MySQL 8.0 + CloudBeaver — tudo pronto para criar suas aplicações.

---

## 📦 O que está incluído

| Serviço | Versão | Porta |
|---|---|---|
| PHP | 8.1 (mod_php) | — |
| Apache | 2.4 | `8080` |
| MySQL | 8.0 | `3306` |
| CloudBeaver | latest | `8978` |

### Extensões PHP instaladas
`pdo_mysql` `mysqli` `gd` `zip` `mbstring` `curl` `xml` `bcmath` `opcache` `intl` `exif` `fileinfo` `redis` + **Composer**

---

## 🏗️ Arquitetura

```
┌─────────────────────────────────────────────────────────┐
│                     SEU COMPUTADOR                       │
│                                                          │
│   Navegador          DBeaver /        ./www/             │
│   localhost:8080     CloudBeaver      seus projetos      │
│        │             localhost:8978        │             │
│        │                  │                │             │
│  ──────┼──────────────────┼────────────────┼──────────  │
│        │     DOCKER       │                │             │
│        ▼                  ▼                ▼             │
│  ┌───────────┐    ┌─────────────┐   ┌──────────────┐   │
│  │  Apache   │    │ CloudBeaver │   │    Volume     │   │
│  │  PHP 8.1  │◄───│  (Web GUI)  │   │  ./www ──►   │   │
│  │  :80      │    │  :8978      │   │ /var/www/html │   │
│  └─────┬─────┘    └──────┬──────┘   └──────────────┘   │
│        │                  │                              │
│        └──────────┬───────┘                             │
│                   ▼                                      │
│           ┌──────────────┐                              │
│           │   MySQL 8.0  │                              │
│           │   :3306      │                              │
│           │ 💾 mysql_data│                              │
│           └──────────────┘                              │
│                                                          │
└─────────────────────────────────────────────────────────┘
```

---

## 🚀 Como usar

### 1. Crie uma pasta para o ambiente

```bash
mkdir devtools && cd devtools
```

### 2. Baixe o docker-compose.yml

```bash
curl -O https://raw.githubusercontent.com/lucasimorel/devtools-env/main/docker-compose.yml
```

Ou crie manualmente o arquivo `docker-compose.yml` com o conteúdo abaixo:

```yaml
services:

  php_apache:
    image: lucasimorel/devtools-env:latest
    container_name: php_apache
    restart: unless-stopped
    ports:
      - "8080:80"
    volumes:
      - ./www:/var/www/html
    depends_on:
      - mysql
    networks:
      - devtools_network

  mysql:
    image: mysql:8.0
    container_name: mysql_db
    restart: unless-stopped
    ports:
      - "3306:3306"
    environment:
      MYSQL_ROOT_PASSWORD: root123
      MYSQL_DATABASE: meu_banco
      MYSQL_USER: dev
      MYSQL_PASSWORD: dev123
    volumes:
      - mysql_data:/var/lib/mysql
    networks:
      - devtools_network

  cloudbeaver:
    image: dbeaver/cloudbeaver:latest
    container_name: cloudbeaver
    restart: unless-stopped
    ports:
      - "8978:8978"
    volumes:
      - cloudbeaver_data:/opt/cloudbeaver/workspace
    depends_on:
      - mysql
    networks:
      - devtools_network

volumes:
  mysql_data:
  cloudbeaver_data:

networks:
  devtools_network:
    driver: bridge
```

### 3. Suba o ambiente

```bash
mkdir -p www
docker compose up -d
```

Pronto! ✅

---

## 🌐 Acessos

| O que | URL |
|---|---|
| **Sua aplicação PHP** | http://localhost:8080 |
| **CloudBeaver** (gerenciador do banco) | http://localhost:8978 |
| **MySQL direto** (DBeaver Desktop, TablePlus etc) | `127.0.0.1:3306` |

---

## 📁 Onde ficam seus projetos

```
devtools/                    ← pasta que você criou
├── docker-compose.yml
└── www/                     ← SEUS PROJETOS FICAM AQUI
    ├── index.php            ← http://localhost:8080
    ├── meu-site/            ← http://localhost:8080/meu-site
    │   └── index.php
    ├── meu-sistema/         ← http://localhost:8080/meu-sistema
    │   └── index.php
    └── api/                 ← http://localhost:8080/api
        └── index.php
```

> 💡 Qualquer arquivo que você salvar em `./www` aparece **imediatamente** no servidor — sem reiniciar nada.

---

## 🗄️ Configurando o CloudBeaver

Na **primeira vez** que acessar `http://localhost:8978`:

1. Clique em **"Continue as Administrator"** ou crie um usuário admin
2. Vá em **"New Connection"** → escolha **MySQL**
3. Preencha os dados:

| Campo | Valor |
|---|---|
| **Host** | `mysql_db` |
| **Porta** | `3306` |
| **Banco** | `meu_banco` |
| **Usuário** | `dev` |
| **Senha** | `dev123` |

> ⚠️ Use `mysql_db` como host (não `localhost`). O CloudBeaver se comunica com o MySQL pela rede interna do Docker.

4. Clique em **"Test Connection"** → **"Finish"**

---

## ⚙️ Pontos de configuração

### Credenciais do MySQL
Edite o `docker-compose.yml` antes de subir:

```yaml
environment:
  MYSQL_ROOT_PASSWORD: root123    # ← senha do root
  MYSQL_DATABASE: meu_banco       # ← banco criado automaticamente
  MYSQL_USER: dev                 # ← usuário da aplicação
  MYSQL_PASSWORD: dev123          # ← senha do usuário
```

### Mudar as portas (se houver conflito)
```yaml
ports:
  - "9080:80"      # muda 8080 para 9080
  - "3307:3306"    # muda 3306 para 3307
  - "9978:8978"    # muda 8978 para 9978
```

### Conectar ao MySQL via PHP
```php
<?php
$pdo = new PDO(
    'mysql:host=mysql_db;dbname=meu_banco;charset=utf8mb4',
    'dev',
    'dev123'
);
```

> ⚠️ Sempre use `mysql_db` como host dentro do PHP — nunca `localhost`.

### Usar `.htaccess` e mod_rewrite
O `mod_rewrite` já está ativo. Crie normalmente seu `.htaccess`:

```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteRule ^(.*)$ index.php [QSA,L]
```

### Usar Composer
```bash
docker exec -it php_apache bash
composer require vendor/pacote
```

---

## 🛠️ Comandos úteis

```bash
# Subir
docker compose up -d

# Parar
docker compose down

# Ver logs ao vivo
docker compose logs -f

# Entrar no container PHP
docker exec -it php_apache bash

# Entrar no MySQL via terminal
docker exec -it mysql_db mysql -u dev -pdev123 meu_banco

# Reiniciar só o PHP
docker compose restart php_apache

# Atualizar a imagem
docker compose pull && docker compose up -d
```

---

## 🔄 Estrutura dos volumes

| Volume | O que guarda |
|---|---|
| `./www` | Seus arquivos PHP (pasta local mapeada) |
| `mysql_data` | Dados do MySQL (persistem mesmo após `down`) |
| `cloudbeaver_data` | Configurações e conexões do CloudBeaver |

> Os dados do MySQL **não são apagados** ao rodar `docker compose down`. Para apagar tudo: `docker compose down -v`

---

## 📋 Requisitos

- Docker Desktop (Windows / Mac / Linux)
- Docker Engine + Compose (Linux)
- 2GB de RAM disponível
- Portas `8080`, `3306` e `8978` livres

---

## 👤 Autor

**Lucas Imorel** — [hub.docker.com/u/lucasimorel](https://hub.docker.com/u/lucasimorel)

---

## 📄 Licença

MIT — use à vontade em seus projetos.
