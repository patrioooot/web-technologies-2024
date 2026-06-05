<?php
//функция для примера, осуществляющая вывод текстовой информации в файл
//использовать для логирования, можно выводить даже массив
//пример в index.php

function logRequest()
{
    $dir = __DIR__ . '/logs';

    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $currentLog = $dir . '/log.txt';

    $date = date('d.m.Y H:i:s');

    $ip =
        $_SERVER['REMOTE_ADDR']
        ?? 'unknown';

    $agent =
        $_SERVER['HTTP_USER_AGENT']
        ?? 'unknown';

    $record =
        $date .
        ' | IP: ' . $ip .
        ' | ' .
        $_SERVER['REQUEST_URI'] .
        ' | ' .
        $agent .
        PHP_EOL;

    $count = 0;

    if (file_exists($currentLog)) {
        $count = count(file($currentLog));
    }

    if ($count >= 10) {

        $archiveIndex = 0;

        while (
            file_exists(
                $dir .
                '/log' .
                $archiveIndex .
                '.txt'
            )
        ) {
            $archiveIndex++;
        }

        rename(
            $currentLog,
            $dir .
            '/log' .
            $archiveIndex .
            '.txt'
        );
    }

    file_put_contents(
        $currentLog,
        $record,
        FILE_APPEND
    );
}

function _log($s, $suffix = '')
{

    if (is_array($s) || is_object($s)) $s = print_r($s, 1);
    $s = "### " . date("d.m.Y H:i:s") . "\r\n" . $s . "\r\n\r\n\r\n";

    if (mb_strlen($suffix))
        $suffix = "_" . $suffix;

    _writeToFile($_SERVER['DOCUMENT_ROOT'] . "/_log/logs" . $suffix . ".log", $s, "a+");

    return $s;
}

function _writeToFile($fileName, $content, $mode = "w")
{
    $dir = mb_substr($fileName, 0, strrpos($fileName, "/"));
    if (!is_dir($dir)) {
        _makeDir($dir);
    }

    if ($mode != "r") {
        $fh = fopen($fileName, $mode);
        if (fwrite($fh, $content)) {
            fclose($fh);
            @chmod($fileName, 0644);
            return true;
        }
    }

    return false;
}

function _makeDir($dir, $is_root = true, $root = '')
{
    $dir = rtrim($dir, "/");
    if (is_dir($dir)) return true;
    if (mb_strlen($dir) <= mb_strlen($_SERVER['DOCUMENT_ROOT']))
        return true;
    if (str_replace($_SERVER['DOCUMENT_ROOT'], "", $dir) == $dir)
        return true;

    if ($is_root) {
        $dir = str_replace($_SERVER['DOCUMENT_ROOT'], '', $dir);
        $root = $_SERVER['DOCUMENT_ROOT'];
    }
    $dir_parts = explode("/", $dir);

    foreach ($dir_parts as $step => $value) {
        if ($value != '') {
            $root = $root . "/" . $value;

            if (!is_dir($root)) {
                mkdir($root, 0755);
                chmod($root, 0755);
            }
        }
    }
    return $root;
}