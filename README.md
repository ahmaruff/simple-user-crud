# CRUD

Simple CRUD app

## Postman Collection

Please check [crud-testing-postman_collection.json](crud-testing-postman_collection.json)

## Features
- Error handling with custom API response
- Well-defined response format

```json
{
    "status": "success",
    "code": 200,
    "message": "OK",
    "data": {
        "your-data" : "here"
    }
}

{
    "status": "fail",
    "code": 400,
    "message": "some error message",
    "data": {
        "your-data" : "here"
    }
}


{
    "status": "error",
    "code": 500,
    "message": "some error message",
    "data": {
        "your-data" : "here"
    }
}
```
