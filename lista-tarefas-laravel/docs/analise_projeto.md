# Análise do Projeto: Sistema de Gerenciamento de Chamados Técnicos

## Objetivo
Sistema para gerenciamento de chamados técnicos.

## Entidades (Especificação vs Atual)

### 1. Chamado
**Campos Esperados:**
- id
- titulo (string)
- descricao (text)
- prioridade (baixa, média, alta)
- status (aberto, em_atendimento, resolvido, fechado)
- data_abertura (date)
- tecnico_id (FK)
- categoria_id (FK)

**Verificação Necessária:**
- Verificar campos na migration de chamados.
- Verificar relacionamentos no Model `Chamado`.

### 2. Técnico
**Campos Esperados:**
- id
- nome (string)
- email (string)
- especialidade (string)

**Verificação Necessária:**
- Verificar migration de técnicos.
- Verificar Model `Tecnico`.

### 3. Categoria
**Campos Esperados:**
- id
- nome (string)
- sla_horas (int)

**Verificação Necessária:**
- Verificar migration de categorias e alteração para incluir `sla_horas`.
- Verificar Model `Categoria`.

## Regras de Negócio
1. Chamado só pode ser fechado se estiver resolvido.
2. Mostrar SLA estourado.
3. Filtro por prioridade e status.
4. Ordenação automática por prioridade.

## Próximos Passos
- Validar esquema atual do banco de dados.
- Implementar ou ajustar Models conforme necessário.
- Planejar implementação das regras de negócio.
