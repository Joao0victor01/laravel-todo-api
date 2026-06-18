# Laravel Todo API (in‑memory)

Uma API REST simples construída com **Laravel 10** que demonstra boas práticas de rotas, controllers e respostas JSON. O armazenamento é feito em memória apenas para facilitar a execução sem necessidade de banco de dados.

## Requisitos
- PHP >= 8.1
- Composer

## Instalação
```bash
cd /home/impar/github-projects/laravel-todo-api
composer install
```

## Execução
```bash
php artisan serve   # roda em http://127.0.0.1:8000
```
A API ficará disponível em `/api/todos` com os verbos GET, POST, PUT, DELETE.

## Endpoints
| Método | URL | Descrição |
|--------|-----|-----------|
| GET | `/api/todos` | Lista todos os todo items |
| POST | `/api/todos` | Cria um novo (campo `title`, opcional `completed`)
| GET | `/api/todos/{id}` | Busca por ID |
| PUT | `/api/todos/{id}` | Atualiza título/completado |
| DELETE | `/api/todos/{id}` | Remove o item |

## Observação
Como o armazenamento é volátil, os dados são resetados a cada reinício da aplicação – perfeito para demonstrações, tutoriais ou testes rápidos.

## Licença
MIT