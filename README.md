# Plataforma EAD (Laravel + Vue.js)

Projeto base de uma plataforma de cursos online com:

- Ambiente protegido para alunos (autenticação + autorização por perfil).
- Catálogo de cursos por categoria e nível de dificuldade.
- Aulas em vídeo com materiais de apoio (PDF, slides e anexos).
- Controle de progresso por aula, com marcação manual de conclusão.
- Painel administrativo para criação e gestão de cursos, aulas e materiais.

## Perfis de acesso

- **Administrador**: acesso total, gestão de usuários, cursos e permissões.
- **Secretária**: gestão operacional de cursos, turmas e matrículas.
- **Professor**: criação e manutenção de conteúdo.
- **Tutor**: acompanhamento de progresso dos alunos e suporte.
- **Aluno**: consumo do conteúdo e marcação de progresso.

## Estrutura proposta

```text
backend/   -> API Laravel (RBAC, cursos, aulas, progresso, materiais)
frontend/  -> SPA Vue.js (área do aluno e administrativo)
docs/      -> arquitetura, modelo de dados e roadmap
```

## Funcionalidades MVP implementadas neste scaffold

1. Estrutura de modelos e migrações para cursos, aulas, categorias, materiais e progresso.
2. Rotas de API para:
   - Listar cursos
   - Criar cursos
   - Listar aulas de um curso
   - Marcar aula como concluída
3. Controladores iniciais com regras de autorização por perfil.
4. Front-end Vue com:
   - Página de catálogo de cursos
   - Página de detalhes do curso e aulas
   - Marcação de aula concluída
5. Documentação de arquitetura, entidades e roadmap de evolução.

## Próximos passos recomendados

- Instalar Laravel e Vue com ferramentas oficiais (`composer create-project` e `npm create vue@latest`).
- Integrar autenticação (Laravel Sanctum + fluxo de login no Vue).
- Subir armazenamento de mídia (S3/MinIO) para vídeos e materiais.
- Habilitar fila para processamento de vídeo e thumbnails.
- Criar testes automatizados (Feature + Unit + E2E).

## Como testar em localhost

Veja o guia completo em `docs/como-testar-localhost.md` com comandos para subir backend e frontend localmente e validar as portas.

Teste rápido de conectividade:

```bash
bash scripts/test-localhost.sh
```
