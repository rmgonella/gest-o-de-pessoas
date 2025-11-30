# Sistema de Gestão de Pessoas
Autor: Rodrigo Marchi Gonella
Link para teste: https://gestao.techinnovationbr.com.br/public/


Projeto simples (PHP + MySQL) para CRUD de pessoas. Estrutura feita para deploy em hospedagem compartilhada (ex: Hostinger) no subdomínio gestao.techinnovationbr.com.br.

## Estrutura
- public/ -> arquivos públicos (index.html, app.js, styles.css)
- api/ -> roteador e handlers (index.php, pessoas.php)
- lib/ -> factory PDO (db.php)
- config/ -> config.example.php (renomear para config.php)
- sql/ -> schema.sql (criar DB + 3 registros)

## Instalação (resumo)
1. Criar subdomínio `gestao` apontando para a pasta onde o conteúdo `public/` ficará (ex: public_html/gestao).
2. Fazer upload dos arquivos (todo o projeto) para o servidor.
3. Criar banco MySQL no painel e importar `sql/schema.sql` via phpMyAdmin.
4. Copiar `config/config.example.php` -> `config/config.php` e preencher credenciais.
5. Testar endpoints (curl ou navegador): `https://gestao.techinnovationbr.com.br/api/pessoas`
6. Ajustar versão PHP para 8.0/8.1 se necessário.

## Testes com curl
- Listar:
curl -i https://gestao.techinnovationbr.com.br/api/pessoas

- Criar:
curl -i -X POST -H "Content-Type: application/json" -d '{"nome":"Teste","cpf":"000.000.000-00","idade":40}' https://gestao.techinnovationbr.com.br/api/pessoas

- Atualizar:
curl -i -X PUT -H "Content-Type: application/json" -d '{"nome":"Teste 2","cpf":"000.000.000-00","idade":41}' https://gestao.techinnovationbr.com.br/api/pessoas/1

- Deletar:
curl -i -X DELETE https://gestao.techinnovationbr.com.br/api/pessoas/1

## Observações de segurança e deploy
- Proteja `config/config.php` com permissões corretas.
- Em produção, ajuste CORS para aceitar apenas o domínio necessário.
- Habilite ext-pdo_mysql no PHP se houver erro de conexão.
