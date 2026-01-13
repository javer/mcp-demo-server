# Demo MCP server

## Installation

Install composer:
```sh
php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
php composer-setup.php --quiet
```

Install dependencies:
```sh
php composer.phar install
```

## MCP Server Configuration in IDE

### JetBrains IDE (PhpStorm etc.)

Open Settings -> Tools -> GitHub Copilot -> MCP -> Model Context Protocol (MCP) server configurations -> Configure -> use json:
```json
{
    "servers": {
        "symfony-ai-mate": {
            "type": "stdio",
            "command": "/path/to/mcp-demo-server/vendor/bin/mate",
            "args": ["serve"]
        }
    }
}
```

Replace `/path/to/mcp-demo-server/` with the actual path to the cloned repository.

Do not forget to restart your IDE after configuring the MCP server.

## Usage

Ask Copilot in Agent mode about something like:
* Can you give me details about my OS?
* What files do I have in /usr directory?
