# Arquitetura da plataforma EAD

## Visão geral

A solução é dividida em:

- **Backend (Laravel API):** autenticação, autorização, catálogo, conteúdo, progresso e administração.
- **Frontend (Vue SPA):** experiência do aluno e painéis por perfil.
- **Storage:** vídeos e materiais (S3/MinIO), com URLs protegidas quando necessário.

## Módulos de backend

1. **Auth & RBAC**
   - Login via Sanctum.
   - Perfil de acesso por `role`.
2. **Cursos**
   - CRUD de cursos com categoria e nível.
3. **Aulas e Materiais**
   - Vídeo, descrição, ordem e anexos (PDF/Slides/etc).
4. **Matrículas**
   - Vínculo aluno x curso.
5. **Progresso**
   - Registro por aula com marcação manual de conclusão.

## Perfis e permissões sugeridas

- **Administrador:** tudo.
- **Secretária:** gestão operacional (cursos/matrículas/relatórios).
- **Professor:** cria e atualiza conteúdo.
- **Tutor:** acompanha alunos e progresso.
- **Aluno:** consome conteúdo e marca progresso.

## Fluxo do aluno

1. Login.
2. Acessa catálogo por categoria/nível.
3. Entra no curso e escolhe a aula.
4. Assiste ao vídeo e baixa materiais.
5. Marca aula como concluída.
6. Visualiza percentual de progresso.
