<?php
intreface myinterface
{
    public function method_one();
    public function method_two();
}
class myclass implements myinterface
{
    public function method_one()
    {
        echo "This is method one";
    }
    public function method_two()
    {
        echo "This is method two";
    }
}
$obj=new myclass();
$obj->method_one();
$obj->method_two();
?>