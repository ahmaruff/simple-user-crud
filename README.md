# CRUD

Simple CRUD app

## Challege 1
`/one`

## Challege 2
`/two`

## Challege 3

```
GET      /api/users    # list all users data
POST     /api/users    # create new user
GET      /api/users/1  # show single user
PUT      /api/users/1  # update user data
DELETE   /api/users/1  # delete user

POST  /api/users/1/upload-image # upload image user
```

---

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

## Please Check my projects below
- [Tada - markdown todolist cli](https://github.com/ahmaruff/tada)
- [Terminal Chat](https://github.com/ahmaruff/terminal-chat)
- [Laravel Todolist](https://github.com/ahmaruff/todos-laravel-api)
- [CRUD employee](https://github.com/ahmaruff/employee-mgmt)
- [simple CRUD ewallet](https://github.com/ahmaruff/ewallet-php)
- [todolist express js](https://github.com/ahmaruff/todolist-express-vue)
