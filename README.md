# MercadoFácil

Sistema web para gestão e comparação de preços de produtos em supermercados.

## Autor

**Isaac Derick Mota Ribeiro**

Projeto acadêmico desenvolvido para o curso de **Engenharia de Software** do **CEUMA** — **2026**.

## Sobre o projeto

O MercadoFácil permite cadastrar usuários, categorias, supermercados, produtos e preços, além de oferecer funcionalidades como:

- Dashboard com indicadores gerais
- Comparador de preços entre supermercados
- Lista de compras com cálculo de custo

## Tecnologias

- PHP
- MySQL / MariaDB
- Bootstrap 5
- HTML, CSS e JavaScript

## Requisitos

- PHP 8.0 ou superior
- MySQL ou MariaDB
- Servidor web (Apache/Nginx) ou servidor embutido do PHP

## Instalação

1. Clone o repositório:

```bash
git clone https://github.com/kleyber-ribeiro/mercadofacil.git
cd mercadofacil
```

2. Configure o banco de dados:

```bash
cp config/database.example.php config/database.php
```

Edite `config/database.php` com as credenciais do seu banco.

3. Ajuste a URL base em `config/config.php`, se necessário.

4. Execute o projeto localmente:

```bash
php -S localhost:8000
```

5. Acesse no navegador:

```
http://localhost:8000
```

## Estrutura principal

```
MercadoFacil/
├── database/        # Migrations SQL e material didático
├── assets/          # CSS e JavaScript
├── auth/            # Login e logout
├── categorias/      # CRUD de categorias
├── config/          # Configurações do sistema
├── includes/        # Header, menu e footer
├── listas/          # Lista de compras
├── precos/          # Registro de preços
├── produtos/        # CRUD de produtos
├── relatorios/      # Comparador de preços
├── supermercados/   # CRUD de supermercados
└── usuarios/        # CRUD de usuários
```

## Licença

Projeto acadêmico — uso educacional.
