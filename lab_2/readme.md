# LAB 2: Checkpoint 2 - Cloud Native (Lab 2)

Este laboratório demonstra a orquestração de uma stack LAMP (Linux, Apache, MySQL, PHP) utilizando Docker. A aplicação consiste em um gerenciador de tarefas (Tasks) que persiste dados em um banco de dados MySQL 8.0.

- Aluno: Guylherme Ivanildo Miguel (Gilite)

- RM: 562374

- Ambiente: macOS / Docker Desktop

## Tecnologias Utilizadas

- Frontend/Backend: PHP 8.2 + Apache

- Banco de Dados: MySQL 8.0

- Infraestrutura: Docker (Networks, Volumes, Bind Mounts)

## Passo a Passo para Execução

1. Preparação da Infraestrutura
Antes de subir os containers, criamos a rede isolada e o volume para persistência dos dados:

```Bash

docker network create fiap-lab2-net


docker volume create mysql_data_gilite
```

2. Provisionamento do Banco de Dados
O container do MySQL é iniciado com um script init.sql montado no diretório de inicialização do Docker, automatizando a criação das tabelas:

```bash
docker run -d \
  --name db-mysql \
  --network fiap-lab2-net \
  -e MYSQL_ROOT_PASSWORD=fiap_root \
  -e MYSQL_DATABASE=tasks_db \
  -v mysql_data_gilite:/var/lib/mysql \
  -v "$(pwd)/init.sql:/docker-entrypoint-initdb.d/init.sql:ro" \
  mysql:8.0

```

3. Build e Execução da Aplicação PHP
A imagem customizada instala as extensões pdo_mysql necessárias para a comunicação:


```bash
# Build da imagem (executar na pasta do Dockerfile)
docker build -t php-app-gilite:2.0 .

# Execução do container com Bind Mount para desenvolvimento
docker run -d \
  --name php-web-app \
  --network fiap-lab2-net \
  -p 8081:80 \
  -e DB_HOST=db-mysql \
  -e DB_NAME=tasks_db \
  -e DB_PASS=fiap_root \
  -v "$(pwd):/var/www/html" \
  php-app-gilite:2.0
```

## Verificação e Testes
- Acesso Web: http://localhost:8081

- Persistência: Ao remover o container db-mysql e subir novamente, as tarefas cadastradas permanecem salvas no volume mysql_data_gilite.

- Comunicação: O PHP resolve o host db-mysql automaticamente através do DNS interno da rede fiap-lab2-net.


## Limpeza do Ambiente
### Para remover todos os recursos criados neste laboratório:

```Bash
docker rm -f php-web-app db-mysql
docker network rm fiap-lab2-net
docker volume rm mysql_data_gilite
````

![lab1_2}](/lab_2/src/todo.png)
