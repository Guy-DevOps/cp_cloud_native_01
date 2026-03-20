# LAB 1: Página Estática com Bind Mount

O objetivo é subir um NGINX/Apache sem copiar os arquivos para dentro da imagem durante o build.


## Dockerfile (Exemplo NGINX)

```Dockerfile
FROM nginx:alpine

EXPOSE 80
```


## Comando de execução do projeto

```bash

docker run -d \
  --name cp01-lab1-gilite \
  -p 3000:80 \
  -v "$(pwd)/index.html:/usr/share/nginx/html/index.html:ro" \
  nginx:alpine

```


## Para visualizar acessar 

```bash
http://localhost:3000/
```



![lab1_1}](/lab_1/src/lab1_1.png)




## Evidencia terminal 

![lab1_1}](/lab_1/src/ev2.png)



