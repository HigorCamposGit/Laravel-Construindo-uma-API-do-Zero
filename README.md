# 🚀 Laravel: Construindo uma API do Zero

---

## 📋 Sobre o Desafio
Repositório desenvolvido para consolidar os fundamentos da **Formação PHP Experience**. 

---
## O que foi implementado

* **Rotas da API (`routes/api.php`):** configuração dos endpoints REST para listar bandas (`GET /api/bands`), buscar por ID (`GET /api/bands/{id}`), filtrar por gênero (`GET /api/bands/gender/{gender}`) e validar/cadastrar uma nova banda (`POST /api/bands/store`).
* **Controller (`app/Http/Controllers/BandController.php`):** criação dos métodos responsáveis pelas regras de busca, filtragem e validação dos campos obrigatórios (`name` e `gender`), retornando respostas em JSON com os devidos códigos HTTP (`200`, `404` e `422`).
* **Base de dados simulada (`getBands()`):** estruturação de um array de bandas de rock para permitir os testes imediatos da API sem depender de banco de dados externo.
* **Customização da página inicial (`resources/views/welcome.blade.php`):** refatoração da interface padrão do Laravel com HTML semântico, CSS responsivo e links do projeto.
---

## 🛠️ Tecnologias e Ferramentas Utilizadas
* **PHP** (compatível com a versão usada no projeto).
* **Composer** (gerenciador de dependências do PHP).
* **Git**: Sistema de controle de versão distribuído para rastreamento de alterações.
* **GitHub**: Plataforma de hospedagem de código e colaboração.
* **GitHub.dev**: Editor web integrado para edições rápidas no navegador.
* **Git Bash**: Interface de linha de comando para execução de comandos Git.

---

## 🗂️ Fluxo de Trabalho e Comandos Praticados

Durante o desenvolvimento deste desafio, foram aplicados os principais comandos do ciclo de vida do Git:

```bash
git clone [https://github.com/danbonattis/dio-laravel-api](https://github.com/danbonattis/dio-laravel-api)
cd dio-laravel-api

# 2. Navegar até a pasta raiz do projeto
cd desafio-github-markdown

# 3. Criar e alternar para uma nova branch de desenvolvimento
git checkout -b feature/estruturacao-markdown

# 4. Verificar o status das alterações nos arquivos
git status

# 5. Adicionar arquivos modificados à área de stage
git add .

# 6. Registrar as alterações com um commit descritivo
git commit -m "docs: adiciona documentação profissional ao README.md"

# 7. Enviar a branch para o repositório remoto
git origin push feature/estruturacao-markdown
```

---

## 🤝 Conecte-se Comigo

<p align="center">
  <img src="https://github.com/HigorCamposGit.png" width="100px" style="border-radius: 50%;" alt="Foto de Higor de Campos" /><br />
  <b>Projeto atualizado por:</b> <a href="https://github.com/HigorCamposGit">Higor de Campos</a>
</p>

---
