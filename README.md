# openAI Assistant Manager
- Manage threads, assistant, messages
- Chat window both for messages & file analyzer
- GPT model switch option
- PHP8 supported reusable SDK created
- Big file analyzer, vector creation for future use

## Getting Started

- Clone the repo and goto directory
```
git clone git@github.com:rejoan/ai-assistant.git && cd ai-assistant
```

- Install all the required packages with
```
composer install
```

make a DB name `assistants` and rename `config-sample.php` into `config.php`, Change following with your data like

```
define('OPENAI_API_KEY', 'your_key');
define('ENVIROMENT', 'local');
//move "ai-assistant" into "www" or "htdocs" if you xampp user
define('APP_URL', 'base_url/ai-assistant/');
....
```

