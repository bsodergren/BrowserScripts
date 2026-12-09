<?php

/**
 * personal Website for Video files.
 */

declare(strict_types=1);

namespace BrowserScripts;

use Nette\Utils\FileSystem;
use Nette\Utils\Html;
use Nette\Utils\Strings;
use UTM\Utilities\Debug\PrettyArray;
use UTM\Utm;
use UTMTemplate\Render;

class Core
{
    public $scriptBaseDir;

    public $files_array = [];

    public $sortedList = [];

    public $scriptExt = 'user.js';

    public $ElementDir = 'Elements/Card/';

    public $itemParams = [];

    public function __construct()
    {
        $this->scriptBaseDir = Utm::$UTM_CONFIG['PATH']['SCRIPT_SOURCE'];
        // $this->get_filelist($this->scriptBaseDir, $this->scriptBaseDir);
    }

    public function get_filelist($directory, $ext = 'log', $basename = false)
    {

        if (is_dir($directory)) {
            $rii = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($directory));
            foreach ($rii as $file) {
                if ($file->isDir()) {
                    continue;
                }
                $filename = $file->getPathname();
                $filename = FileSystem::normalizePath($filename);

                $regex    = '/(' . $ext . ')$/';

                if (preg_match($regex, $filename)) {
                    if ($basename === true) {
                        $this->files_array[] = basename($filename);
                    } else {
                        $this->files_array[] = $filename;
                    }
                }
            }
        }

        return $this;
    }

    public function grepScript($file)
    {
        $this->itemParams = [];
        $matchTags = [
            'name', 'version', 'description',
        ];

        $fileText = FileSystem::read($file);
        foreach ($matchTags as $tag) {

$pattern =      '/\@' . $tag . '\s+(.*)\s+/';
// preg_match($pattern, $fileText, $output_array);
// ;

            $matched = preg_replace_callback(
                $pattern
           ,
                function ($matches) use ($tag) {

                    return $this->itemParams[$tag] = $matches[1];

                    // return $this->metatags;
                },
                $fileText,
            );
            // utmdump($matched);
        }


    }

    public function buildFileArray()
    {
        sort($this->files_array);
        foreach ($this->files_array as $file) {
            $name = basename($file);
            $fileDesc = basename($file);

            $scriptDir = \dirname($file);
            $scriptDir = str_replace(APP_SCRIPT_SOURCE_DIR . \DIRECTORY_SEPARATOR, '', $scriptDir);
            $fileUrl = str_replace(APP_HOME_DIR, __URL_HOME__, $file);
            $this->grepScript($file);
            $this->itemParams['url'] =  $fileUrl;

            $this->sortedList[$scriptDir][] =$this->itemParams;
            //    echo Html::el('span')->setHtml($scriptDir . '<br>');
        }
//  jbdump( $this->sortedList);
        return $this;
    }

    public function buildSubList($cat, $array)
    {
        $html = '';
        foreach ($array as $id => $row) {

            $fileName =  $row['name'];
            $fileUrl =  $row['url'];
            $fileDesc = $row['description'];
            $link = Html::el('a')->href('javascript:popup("' . $fileUrl . '")')->setText($fileName);

            $html .= Render::return($this->ElementDir . 'item', [
                'urlLink' => $link,
                'Description' => $fileDesc]);

        }

        return Render::return($this->ElementDir . 'details', ['Name' => $cat, 'ItemList' => $html]);

    }

    public function buildList()
    {
        $html = '';
        foreach ($this->sortedList as $cat => $values) {
            $html .= $this->buildSubList($cat, $values);

        }

        return Render::return($this->ElementDir . 'main', ['AccordianItems' => $html]);

    }

    public function render()
    {
        $htmlObj = $this->buildList();

        Display::render($htmlObj);


    }

    public function print()
    {

        jbdump($this->sortedList);
    }
}
