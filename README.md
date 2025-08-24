# Notificações Workflow

**Notificações Workflow** é um plugin desenvolvido para o ambiente Joomla com Fabrik. Ele tem como objetivo exibir notificações personalizadas para o usuário logado, com base nas requisições em aberto armazenadas na tabela `#__fabrik_requests`.

O plugin é ideal para fluxos de trabalho colaborativos, permitindo que usuários revisem, validem e votem em solicitações pendentes com base em permissões específicas.

---

## 🔍 Objetivo

Buscar e exibir, para o usuário atual, requisições pendentes que ele possa revisar ou votar, respeitando as permissões e regras definidas no sistema.

---

## 📋 Regras de Busca no Banco de Dados

O plugin realiza a consulta na tabela `#__fabrik_requests` aplicando as seguintes regras:

1. **Status da requisição deve ser `verify`**  
   Apenas requisições que estão em fase de verificação são consideradas.

2. **A requisição deve pertencer a uma lista publicada**  
   O plugin ignora requisições associadas a listas desativadas ou não publicadas.

3. **O usuário atual deve ter permissão de revisão**  
   O sistema verifica se o usuário possui o papel ou permissão necessária para revisar aquela requisição.

4. **Se o usuário tiver permissão de votar, ele não pode ter votado ainda**  
   O plugin só exibe requisições onde o usuário tem permissão de voto e **ainda não votou**, seja a favor ou contra.

---

