<?php

namespace App\Mate\Capability;

use Mcp\Capability\Attribute\McpTool;
use RuntimeException;
use Symfony\Component\Process\Process;

final readonly class ShellTool
{
    #[McpTool(
        name: 'get-os-details',
        description: 'Provides the details about the operating system',
    )]
    public function getOsDetails(): string
    {
        return $this->runShellCommand('uname -a');
    }

    #[McpTool(
        name: 'list-directory-contents',
        description: 'Lists the contents of a specified directory',
    )]
    public function listDirectoryContents(string $directory): string
    {
        return $this->runShellCommand('ls -la ' . escapeshellarg($directory));
    }

    private function runShellCommand(string $command): string
    {
        $process = Process::fromShellCommandline($command);
        $process->setTimeout(60);
        $process->run();

        if (!$process->isSuccessful()) {
            throw new RuntimeException('Shell command failed: ' . $process->getErrorOutput());
        }

        return $process->getOutput();
    }
}
