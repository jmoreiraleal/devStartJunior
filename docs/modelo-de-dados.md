# Modelo de dados (resumo)

## Entidades principais

- `users`
  - `id`, `name`, `email`, `password`, `role`
- `categories`
  - `id`, `name`, `slug`, `description`
- `courses`
  - `id`, `category_id`, `author_id`, `title`, `slug`, `description`, `difficulty_level`, `is_published`
- `lessons`
  - `id`, `course_id`, `title`, `description`, `video_url`, `duration_seconds`, `position`
- `lesson_materials`
  - `id`, `lesson_id`, `title`, `material_type`, `file_url`
- `enrollments`
  - `id`, `user_id`, `course_id`, `status`, `enrolled_at`
- `lesson_progress`
  - `id`, `enrollment_id`, `lesson_id`, `is_completed`, `completed_at`, `last_watched_second`

## Regras

- Um aluno só marca progresso se estiver matriculado no curso.
- A conclusão de curso pode ser calculada por: `aulas_concluidas / total_aulas`.
- Curso pode ser filtrado por categoria e dificuldade.
