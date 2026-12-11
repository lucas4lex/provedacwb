# PHP 5.6 no Vercel via GitHub

Projeto-base experimental para testar PHP 5.6 + Apache usando o runtime de containers do Vercel.

## Estrutura

```text
.
├── Dockerfile.vercel
├── .gitignore
├── README.md
└── public/
    ├── index.php
    └── .htaccess
```

## Importante

- PHP 5.6 está fora de suporte e não recebe correções de segurança.
- O Vercel executa este projeto como um container HTTP. O runtime de containers tem cobrança e limites próprios; confira o plano e os limites atuais antes de colocar em produção.
- Containers do Vercel são efêmeros/sem estado persistente. Não use o disco local para guardar uploads, sessões ou dados que precisem sobreviver a reinicializações. Use armazenamento externo.
- O uso de uma imagem antiga `php:5.6-apache` é legado e pode apresentar falhas de build por causa da idade da imagem e de seus repositórios de sistema. Este projeto é um ponto de partida, não uma garantia de compatibilidade.
- Não coloque senhas, tokens ou arquivos privados dentro de `public/`.

## Testar localmente (Docker)

Na raiz do projeto:

```bash
docker build -f Dockerfile.vercel -t php56-vercel .
docker run --rm -p 8080:80 php56-vercel
```

Abra http://localhost:8080

## Publicar pelo GitHub

1. Crie um repositório no GitHub.
2. Envie todos os arquivos deste projeto para a raiz do repositório.
3. No Vercel, escolha **Add New → Project** e importe o repositório.
4. Em Framework Preset, selecione **Other** ou **Container**, caso a opção apareça. O arquivo `Dockerfile.vercel` na raiz sinaliza o deploy por container.
5. Faça o deploy.
6. Depois, cada push na branch conectada poderá iniciar um novo deploy.

Se o Vercel detectar outro framework, force o preset Container nas configurações do projeto, conforme a documentação atual do Vercel.

## Adaptar seu site

Coloque os arquivos públicos do site dentro de `public/`:
- `index.php`
- outras páginas `.php`
- CSS, JavaScript e imagens

Mantenha configurações privadas e segredos fora de `public/`. Antes de migrar um site real, teste extensões PHP, conexões com banco, uploads, sessões e regras de URL.
