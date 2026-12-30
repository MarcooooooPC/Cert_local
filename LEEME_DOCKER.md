# Cert con Docker (solo desarrollo)

Portal en http://cert.local:8090, administración en http://cert.local:8090/admin/. Tiene su propio MySQL y no choca con Gesto ni con MAMP. Hostinger no usa Docker.

## Instalar en la laptop (Windows con WSL2)

1. En el Mac, empaqueta los datos. El archivo lleva claves y datos personales: pásalo por un medio seguro, nunca por git.
   ```bash
   docker compose exec -T mysql sh -c 'MYSQL_PWD=cert mysqldump -ucert --single-transaction --no-tablespaces --default-character-set=utf8mb4 --hex-blob certificados_local' > storage/backups/cert.sql
   COPYFILE_DISABLE=1 tar -czf storage/backups/cert-datos.tar.gz .env uploads storage/backups/cert.sql
   ```
2. En la laptop, abre el Bloc de notas **como administrador** y agrega a `C:\Windows\System32\drivers\etc\hosts`:
   ```
   127.0.0.1 cert.local
   ```
3. En la terminal de **Ubuntu**:
   ```bash
   cd ~
   git clone https://github.com/MarcooooooPC/Cert_local.git cert
   cd cert
   ```
4. Copia `cert-datos.tar.gz` a `\\wsl$\Ubuntu\home\TU_USUARIO\cert` y ejecuta:
   ```bash
   tar -xzf cert-datos.tar.gz && rm cert-datos.tar.gz
   docker compose up -d --build
   docker compose exec -T mysql sh -c 'MYSQL_PWD=cert mysql -ucert --default-character-set=utf8mb4 certificados_local' < storage/backups/cert.sql
   ```

Importar `cert.sql` **reemplaza** los certificados que haya en esa máquina.

## Uso diario

`docker compose up -d` para encender y `docker compose stop` para apagar. **Nunca uses `docker compose down -v`**: borra la base local.

Gesto lo consulta con `LEGALITY_URL=http://cert.local:8090` en su `.env`; `LEGALITY_API_KEY` debe ser igual a `GESTO_API_KEY` en el `.env` de Cert.

Pruebas (sin las variables de base del contenedor, que hacen fallar 4):
```bash
docker compose exec -u www-data web env -u DB_DRIVER -u DB_HOST -u DB_NAME -u DB_USER -u DB_PASS php tests/run.php
```
