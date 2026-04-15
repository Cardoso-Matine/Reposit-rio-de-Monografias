# Repositório de Monografias - Universidade Politécnica

Sistema simples em PHP + MySQL para gerenciamento de monografias universitárias.

## Funcionalidades

- Upload de monografias em PDF com metadados (título, autor, curso, ano)
- Listagem de todas as monografias na página inicial
- Pesquisa simples por título
- Visualização de PDFs no navegador

## Tecnologias

- PHP puro (sem frameworks)
- MySQL
- HTML básico
- CSS simples

## Instalação

1. Certifique-se de que o XAMPP está instalado e rodando (Apache e MySQL).
2. Coloque os arquivos na pasta `htdocs` do XAMPP (já feito).
3. Acesse `http://localhost/repositorio/index.php` no navegador.
4. O sistema criará automaticamente o banco de dados e a tabela na primeira execução.

## Estrutura de Arquivos

- `index.php` - Página inicial com lista de monografias
- `upload.php` - Formulário de upload
- `buscar.php` - Página de busca
- `detalhes.php` - Visualização do PDF
- `conexao.php` - Conexão com MySQL e criação do banco/tabela
- `uploads/` - Pasta para armazenar os PDFs

## Banco de Dados

Tabela `monografias`:
- id (INT AUTO_INCREMENT PRIMARY KEY)
- titulo (VARCHAR 255)
- autor (VARCHAR 100)
- curso (VARCHAR 100)
- ano (INT)
- arquivo_pdf (VARCHAR 255)

## Uso

1. Acesse a página inicial para ver todas as monografias.
2. Use o link "Upload de Nova Monografia" para adicionar uma nova.
3. Use a busca para encontrar monografias por título.
4. Clique em "Visualizar PDF" para abrir o arquivo.

## Segurança

- Validação básica de tipo de arquivo (apenas PDF)
- Escape de strings para prevenir SQL injection
- Nomes únicos para arquivos para evitar conflitos