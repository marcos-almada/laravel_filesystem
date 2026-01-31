# 📂 Estudo do Laravel FileSystem (Storage)

O foco deste módulo foi dominar o sistema de arquivos do Laravel, que fornece uma poderosa abstração (baseada no pacote *Flysystem*) para interagir com discos locais e em nuvem de forma padronizada.

## 🚀 O que foi abordado

- **Configuração de Discos:** Entendimento do arquivo `config/filesystems.php` e a diferença entre os discos `local`, `public` e `s3`.
- **Manipulação de Arquivos (CRUD):**
  - **Gravação:** Uso de `Storage::put` e `append` para criar logs ou salvar dados.
  - **Leitura:** Recuperação de conteúdo com `get` e verificação de existência (`exists/missing`).
  - **Exclusão:** Remoção segura de arquivos e diretórios.
- **Gestão de Pastas:** Como criar, listar e apagar diretórios inteiros via código.
- **Metadados:** Acesso a informações técnicas como tamanho, tipo MIME e data de modificação.
- **Uploads e Downloads:**
  - Implementação de formulários de upload seguros.
  - Validação de arquivos (MIME types, tamanho máximo).
  - Geração de respostas de download direto e URLs públicas.
- **Formato JSON:** Leitura e escrita de arquivos JSON para armazenamento de dados estruturados simples.

## 🛠️ Tecnologias Utilizadas

- **PHP 8.4**
- **Laravel 11**
- **Laravel Storage Facade** (Interação com disco)
- **Blade** (Interface para Uploads)
- **Bootstrap/Tailwind** (Layout básico)

