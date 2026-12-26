<?php

namespace App\Console\Commands;

use Illuminate\Foundation\Console\ServeCommand as BaseServeCommand;

class ServeCommand extends BaseServeCommand
{
    protected function serverCommand()
    {
        $command = parent::serverCommand();

        $tmp = storage_path('framework/tmp');
        if (! is_dir($tmp)) {
            @mkdir($tmp, 0777, true);
        }

        $option = '-d';
        $value = 'upload_tmp_dir='.$tmp;

        if ($this->runsInProcessGroup()) {
            $index = array_search('--', $command, true);
            if ($index !== false) {
                array_splice($command, $index + 2, 0, [$option, $value]);
            }

            return $command;
        }

        array_splice($command, 1, 0, [$option, $value]);

        return $command;
    }
}
