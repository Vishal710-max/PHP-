<!-- Q1:Write a PHP menu driven program using switch case to perform all 
 Arithmetic operations on two Integers. -->

<?php
    function add($a,$b)
        {
            echo "addition is:",$a+$b;
        }     
    
        function sub($a,$b)
        {
            echo "Substraction is:",$a-$b;
        }     
    
        function mul($a,$b)
        {
            echo "Multiplaction is:",$a*$b;
        }      

        function div($a,$b)
        {
            echo "Division is:",$a/$b;
        }

        function mod($a,$b)
        {
            echo "MOdulation is:",$a%$b;
        }

    $ch=0;     
    do
    {
        echo "\n\n\n1:Addition \n2:Substraction \n3:Multiplication \n4:Division \n5:Modulation \n6:Exit";
        $ch=(int) readline("\nEnter the choice :");
        if ($ch==6)break;
        $a=10;//(int) readline("Enter the First no :");
        $b=20;//(int) readline("Enter the Second no :");
        switch ($ch)
        {   
                case 1:
                    add($a,$b);
                    break;

                case 2:
                    sub($a,$b);
                    break;

                case 3:
                    mul($a,$b);
                    break;

                case 4:
                    div($a,$b);
                    break;

                case 5:
                    mod($a,$b);
                    break;
                
                case 6:

                default :
                    {
                        echo "Wrong Input :";
                        break;
                    }
                             
            }
    }while ($ch!=6);
?>