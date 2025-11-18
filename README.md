# 📝 **Mini CRM de Contatos – README Oficial**

## 📌 Visão Geral

Este projeto é um **Mini CRM de Contatos** desenvolvido em **Laravel**, com foco em demonstrar:

- CRUD completo com validação via **Form Requests**
- **API Resources** para serialização de saída
- Processamento assíncrono via **Jobs**
- **Events**, **Listeners** e **Observers**
- Atualização **em tempo real** usando **Laravel Reverb**
- Testes de integração cobrindo o fluxo principal

O código foi estruturado para manter clareza, coesão e facilidade de manutenção.

---

# 🚀 **1. Setup do Projeto**

Você pode rodar o projeto usando **Laravel Sail (Docker nativo)** ou seu ambiente local.

---

## ✔️ **1.1. Setup com Laravel Sail (recomendado)**

### 1. Clonar o repositório
```bash
git clone https://github.com/seu-usuario/seu-repo.git
cd seu-repo
```

### 2. Copiar variáveis de ambiente
```bash
cp .env.example .env
```

### 3. Instalar dependências
```bash
composer install
```

### 4. Subir containers
```bash
./vendor/bin/sail up -d
```

### 5. Gerar chave da aplicação
```bash
./vendor/bin/sail artisan key:generate
```

### 6. Rodar migrações
```bash
./vendor/bin/sail artisan migrate
```

---

## ✔️ **1.2. Setup Local (sem Docker)**

### Requisitos
- PHP 8.2+
- MySQL ou MariaDB
- Redis
- Composer

### Comandos

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

---

# 🧪 **2. Rodando os Testes**

```bash
php artisan test
```

Todos os testes de CRUD e processamento de score já estão incluídos.

---

# ⚙️ **3. Filas e Processamento do Score**

O processamento de score funciona de forma **assíncrona** usando um **Job** na fila `contacts`.

---

## ✔️ **3.1. Subir o worker da fila**

### Via Sail:
```bash
./vendor/bin/sail artisan queue:work --queue=contacts
```

### Via ambiente local:
```bash
php artisan queue:work --queue=contacts
```

O job `ProcessContactScore` irá:

1. Simular processamento pesado
2. Gerar um score aleatório (0 a 100)
3. Atualizar o contato no banco
4. Disparar o evento `ContactScoreProcessed`
5. Enviar broadcast via Reverb

---

# 📡 **4. Laravel Reverb (Broadcast em Tempo Real)**

O Reverb é utilizado para enviar o contato atualizado em tempo real após o processamento de score.

---

## ✔️ **4.1. Iniciar o servidor do Reverb**

### Com Sail:
```bash
./vendor/bin/sail artisan reverb:start
```

### Local:
```bash
php artisan reverb:start
```

---

## ✔️ **4.2. Exemplo de assinatura do canal (JavaScript)**

Use o exemplo abaixo para ouvir atualizações em tempo real no front-end.

```html
<script src="https://cdn.jsdelivr.net/npm/laravel-echo@latest/dist/echo.iife.js"></script>
<script src="https://cdn.jsdelivr.net/npm/pusher-js@latest/dist/web/pusher.min.js"></script>

<script>
    window.Echo = new Echo({
        broadcaster: 'reverb',
        key: 'local',          // Ajuste se necessário
        wsHost: window.location.hostname,
        wsPort: 8080,          // Porta padrão do Reverb
        forceTLS: false,
        disableStats: true,
    });

    const contactId = 1; // ID do contato que você quer escutar

    window.Echo.channel(`contacts.${contactId}`)
        .listen('ContactScoreProcessed', (event) => {
            console.log('Score atualizado:', event.contact);
        });
</script>
```

Assim que o job finalizar e emitir o broadcast, o front receberá o objeto atualizado do contato.

---

# 📚 **5. Estrutura do Projeto**

```
app/
  Events/
  Http/
    Controllers/
    Requests/
    Resources/
  Jobs/
  Listeners/
  Models/
  Observers/
database/
tests/
```

- **Form Requests** → validação centralizada
- **API Resources** → respostas JSON consistentes
- **Observers** → normalização de telefone e logs
- **Jobs/Events/Listeners** → fluxo assíncrono limpo
- **Broadcast** → real-time com Reverb

---

# 🔥 **6. Endpoints Principais**

## CRUD
| Método | Rota | Ação |
|--------|-------|------|
| POST | `/api/contacts` | Criar contato |
| GET | `/api/contacts` | Listar contatos |
| GET | `/api/contacts/{id}` | Exibir contato |
| PUT | `/api/contacts/{id}` | Atualizar contato |
| DELETE | `/api/contacts/{id}` | Soft delete |

## Processar score
```http
POST /api/contacts/{id}/process-score
```

---

# 🏁 **7. Conclusão**

Este projeto demonstra um fluxo completo de backend profissional em Laravel:

- CRUD completo
- Validação robusta
- Processamento assíncrono
- Observers e eventos
- Broadcast real-time
- Testes automatizados
- Documentação clara

Sinta-se à vontade para melhorar e expandir!

