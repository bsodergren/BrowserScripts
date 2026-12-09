<?php
use BrowserScripts\Core;
use Nette\Utils\FileSystem;
use Nette\Utils\Html;
use UTM\Utilities\Debug\PrettyArray;
use UTM\Utm;
use Nette\Utils\Strings;

require_once '.config.php';


$core = new Core();
$core->get_filelist($core->scriptBaseDir, $core->scriptExt);
$core->buildFileArray()->render();
// $filelist = get_filelist(Utm::$UTM_CONFIG['PATH']['SCRIPT_SOURCE'],'user.js');



/*
$ul = Html::el('ul');
foreach($filelist as $file){
    $fileName = basename($file);
    $scriptDir = dirname($file);
   $scriptDir = str_replace(APP_HOME_DIR,'',$scriptDir);
    echo Html::el('span')->setHtml($scriptDir . '<br>');


    $fileUrl = str_replace(APP_HOME_DIR,__URL_HOME__,$file);
    $fileName = basename($file);

$link = Html::el('a')->href( $fileUrl)->setText($fileName)->target("fasdsfd");
    $ul->create('li')->setText($link);

// '<a href="index.php?id=10&amp;lang=en"></a>'
    // echo $fileUrl . "<br>";
}
echo $ul;
*/

// get_filelist($directory, $ext = 'log', $basename = false)

// print_r( Utm::$UTM_CONFIG );
