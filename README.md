#  Gerador de Currículos Online Profissional

O Gerador de Currículos Online é uma aplicação web desenvolvida para simplificar a criação de currículos com um design limpo, moderno e profissional, seguindo a estética do Bootstrap 5.

O projeto permite a inserção dinâmica de múltiplas experiências profissionais e formações acadêmicas, processando os dados para gerar um currículo formatado e pronto para impressão/exportação em PDF.

---
**## Contexto Acadêmico**

**Este projeto foi desenvolvido como parte da Atividade Prática Orientada (APO) para a disciplina de Fundamentos de Programação para Internet, com o objetivo de proporcionar a vivência no desenvolvimento de software web, aplicando as técnicas de programação explicadas na matéria.**

## Tecnologias Utilizadas

Este projeto é baseado em uma arquitetura tradicional de Full-Stack para web:

* **Front-end (Estrutura e Estilo):**
    * **HTML5:** Estrutura semântica do formulário.
    * **CSS3 (Bootstrap 5):** Responsividade, layout e estilo minimalista.
    * **JavaScript (ES6+):** Lógica dinâmica para manipulação do formulário (adição/remoção de campos).
* **Back-end (Processamento):**
    * **PHP:** Coleta, sanitização e processamento dos dados do formulário (`POST`).

---

## Funcionalidades Principais

* **Design Responsivo:** Layout profissional adaptado para mobile e desktop (Bootstrap 5).
* **Adição Dinâmica:** Botões **'+'** para adicionar múltiplas seções de **Experiências Profissionais** e **Formação Acadêmica**.
* **Contador de Caracteres:** Feedback visual para campos de texto longos (Resumo e Atividades).
* **Cálculo de Idade:** Idade calculada automaticamente a partir da Data de Nascimento.
* **Segurança:** Sanitização de entradas do usuário para prevenir XSS e injeção de código.
* **Geração de CV:** Processamento dos dados para injeção em um template HTML final, pronto para impressão/PDF.
* **Validação de Dados:** Validação de e-mail, telefone e URLs no backend.
* **Formatação de Datas:** Conversão automática de datas para formato extenso em português.

---

## Pré-requisitos

Para rodar este projeto localmente, você precisará de um ambiente que suporte PHP.

* **Servidor Web Local:**
    * **XAMPP, WAMP, MAMP** ou qualquer servidor Apache/Nginx com suporte a PHP.
    * Versão mínima do **PHP: 7.4+**

---

## Instalação e Uso

Siga os passos abaixo para configurar e executar o gerador de currículos:

### 1. Clonar o Repositório

Supondo que você baixou ou clonou o código, coloque a pasta `gerador_curriculo_2` no diretório raiz do seu servidor local (`htdocs` no XAMPP, `www` no WAMP, etc.).

### 2. Estrutura de Arquivos

Certifique-se de que sua pasta contém os seguintes arquivos na raiz:

```
/gerador_curriculo_2
├── index.html      # Formulário principal (Front-end)
├── style.css       # Estilos customizados (CSS)
├── script.js       # Lógica dinâmica (JavaScript)
├── processa.php    # Lógica de processamento e geração do CV (Back-end)
└── README.md       # Documentação do projeto
```

### 3. Acessar a Aplicação

1.  Inicie o Apache e o PHP no seu ambiente local (XAMPP/WAMP/MAMP).
2.  Abra seu navegador e acesse o caminho do projeto:
    ```
    http://localhost/gerador_curriculo_2/index.html
    ```

### 4. Geração do Currículo

1.  Preencha as seções do formulário.
2.  Use os botões **'+'** para adicionar múltiplas experiências e formações.
3.  Clique no botão **"Gerar Currículo"**.
4.  O script PHP irá processar os dados e exibir o template final do currículo no navegador.
5.  Use o botão **"Imprimir"** no currículo gerado para salvar como PDF ou imprimir.

---

## Observações Técnicas

* **Idade Automática:** O campo de idade é calculado automaticamente ao preencher a data de nascimento.
* **Checkbox "Atual":** Ao marcar "Atual" em uma experiência profissional, o campo de data fim é desabilitado automaticamente.
* **Contadores de Caracteres:** Limite de 300 caracteres para resumo e 500 para atividades, com indicador visual.
* **Campos Dinâmicos:** Possibilidade de adicionar quantas experiências e formações forem necessárias.
* **Remoção de Itens:** Cada item dinâmico adicionado possui um botão × para remoção.

## Licença

Este projeto foi desenvolvido para fins educacionais como parte da disciplina de Fundamentos de Programação para Internet.

---

## Créditos

**Desenvolvido por:** Beatriz Vesco Diniz  