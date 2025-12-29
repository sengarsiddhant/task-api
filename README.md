# Task API (PHP)

Simple RESTful Task Management API implemented without Composer or external dependencies.

## Features
- Tasks have: `id`, `title`, `description`, `status` (`pending`|`completed`)
- Endpoints: GET /tasks, GET /tasks/{id}, POST /tasks, PUT /tasks/{id}, DELETE /tasks/{id}
- JSON input/output, file-backed storage (`data/tasks.json`)

## Run
On Windows, run:

```
cd task-api
run_server.bat
```

Or directly:

```
php -S localhost:8000 -t public
```

## Examples
Create a task:

```
curl -X POST http://localhost:8000/tasks -H "Content-Type: application/json" -d "{\"title\":\"Buy milk\",\"description\":\"Get 2 liters\"}"
```

List tasks:

```
curl http://localhost:8000/tasks
```

Update a task:

```
curl -X PUT http://localhost:8000/tasks/1 -H "Content-Type: application/json" -d "{\"status\":\"completed\"}"
```

Delete a task:

```
curl -X DELETE http://localhost:8000/tasks/1
```

## Tests
Run repository tests (no external frameworks required):

```
php tests/test_repository.php
```

## Design & Extensibility notes
- Small, single-responsibility classes: `Task`, `TaskRepository`, `TaskController`, `Response`.
- `TaskRepository` uses a simple JSON file for persistence but can be replaced with a DB-backed implementation by swapping the repository.
- Validation logic centralized in controller; could be extracted to a validator for reuse.
- No framework chosen to keep this self-contained.
