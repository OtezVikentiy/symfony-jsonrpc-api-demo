# symfony-jsonrpc-api-demo

[![CI](https://github.com/OtezVikentiy/symfony-jsonrpc-api-demo/actions/workflows/ci.yml/badge.svg)](https://github.com/OtezVikentiy/symfony-jsonrpc-api-demo/actions/workflows/ci.yml)

A small but realistic task-tracker API built with
[otezvikentiy/json-rpc-api](https://github.com/OtezVikentiy/symfony-jsonrpc-api-bundle) —
a Symfony bundle for JSON-RPC 2.0 APIs.

Everything the bundle offers is shown working together in one place:
attribute-driven methods, DTO validation, batch requests, API versioning
(v1/v2), OpenAPI generation and request logging with sensitive-data masking.

Storage is a plain JSON file (`var/data/tasks.json`) on purpose: the demo is
about the API layer, not about persistence. Swapping in Doctrine changes only
`src/Task/TaskStorage.php`.

## Read the write-up

[Build a JSON-RPC 2.0 API in Symfony in 15 Minutes](https://dev.to/otezvikentiy/build-a-json-rpc-20-api-in-symfony-in-15-minutes-from-composer-require-to-openapi-5bpk)
walks through this exact demo end-to-end. It's worth reading alongside the code for the
reasoning behind two things that aren't obvious from the DTOs alone:

- why required params go through the constructor and optional ones through setters
  (`src/RPC/V1/CreateTask/CreateTaskRequest.php`) — it's what buys strict,
  type-hint-derived validation instead of silent coercion
- how `JRPCException` (`src/RPC/V1/GetTaskMethod.php`) keeps error handling consistent:
  domain errors like "task not found" become proper JSON-RPC error objects, while
  anything unexpected is sanitized to a generic `-32603 Internal error` for the client,
  with the real stack trace going only to logs

## Requirements

PHP 8.4, Composer. No database, no external services.

## Run it

```bash
composer install
php -S localhost:8000 -t public
```

## Try it

Create a task:

```bash
curl -s -X POST http://localhost:8000/api/v1 \
  -H "Content-Type: application/json" \
  -d '{"jsonrpc":"2.0","method":"createTask","params":{"title":"Try the demo","assigneeEmail":"alice@example.com"},"id":1}'
```

List tasks (v1, plain list with an optional status filter):

```bash
curl -s -X POST http://localhost:8000/api/v1 \
  -H "Content-Type: application/json" \
  -d '{"jsonrpc":"2.0","method":"listTasks","params":{"status":"todo"},"id":2}'
```

Same method, version 2 — pagination added, v1 untouched:

```bash
curl -s -X POST http://localhost:8000/api/v2 \
  -H "Content-Type: application/json" \
  -d '{"jsonrpc":"2.0","method":"listTasks","params":{"page":1,"perPage":3},"id":3}'
```

Batch — several calls in one HTTP request:

```bash
curl -s -X POST http://localhost:8000/api/v1 \
  -H "Content-Type: application/json" \
  -d '[{"jsonrpc":"2.0","method":"createTask","params":{"title":"One"},"id":1},
       {"jsonrpc":"2.0","method":"createTask","params":{"title":"Two"},"id":2},
       {"jsonrpc":"2.0","method":"listTasks","params":{},"id":3}]'
```

Validation is strict — wrong types are rejected, not coerced:

```bash
curl -s -X POST http://localhost:8000/api/v1 \
  -H "Content-Type: application/json" \
  -d '{"jsonrpc":"2.0","method":"createTask","params":{"title":123},"id":4}'
# -> {"jsonrpc":"2.0","error":{"code":-32602,"message":"Invalid params. ..."},"id":4}
```

## What to look at

| Scenario | Where |
|---|---|
| A method: attribute + Request DTO + Response DTO | `src/RPC/V1/CreateTaskMethod.php`, `src/RPC/V1/CreateTask/` |
| Required vs optional params (constructor vs setters) | `src/RPC/V1/CreateTask/CreateTaskRequest.php` |
| Domain errors as JSON-RPC errors (`JRPCException`) | `src/RPC/V1/GetTaskMethod.php` |
| Lists of objects in a response (adder pattern) | `src/RPC/V1/ListTasks/ListTasksResponse.php` |
| API versioning via namespace (`RPC\V2` → `/api/v2`) | `src/RPC/V2/ListTasksMethod.php` |
| Payload/batch limits, CORS, log masking config | `config/packages/ov_json_rpc_api.yaml` |
| Generated OpenAPI specs | `public/openapi/` |
| Functional tests through the real endpoint | `tests/RPC/`, `tests/BatchTest.php` |

## Tests

```bash
vendor/bin/phpunit
```

## License

MIT
