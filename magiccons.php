<?php
namespace fruite;
echo __FILE__;
echo "<br>";
echo __DIR__;
echo __LINE__;

echo "<br>";
class Myfruite {
    public function Mymango(){
        return Myfruite::class;

    }
}

$mango = new Myfruite();
echo $mango->Mymango();
echo "<br>";
function Myfunction(){
    return __namespace__;

}
echo Myfunction();


