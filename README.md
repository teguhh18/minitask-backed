#
- Laravel
- Laravel Sanctum
- Mysql

## Default User
- admin = **email:admin@gmail.com password:password**
- developer = **email:developer@gmail.com password:password**

## Cara Jalankan Backend
- Jalankan php artisan migrate --seed.
- jalankan php artisan serve.

### Endpoint Login
- post /api/login 
- isi email dan password

### Endpoint
- Get /api/admin/project
- post /api/admin/project
- get /api/admin/project/{id}
- put /api/admin/project/{id}
- delete /api/admin/project/{id}

- Get /api/task
- post /api/task
- get /api/task/{id}
- put /api/task/{id}
- delete /api/task/{id}

## CATATAN
**untuk ubah data/put, di requestnya formdata nya tambahkan "_method', 'PUT'"**

