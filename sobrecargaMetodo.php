<?php 
    class Calculadora{
        public function somar(){
            $numArgs = func_num_args();

            if($numArgs == 2 && is_int(func_get_arg(0)) && is_int(func_get_arg(1))){
                return $this -> somarInteiros(func_get_arg(0), func_get_arg(1));
            }elseif($numArgs == 2 && is_float(func_get_arg(0)) && is_float(func_get_arg(1))){
                return $this -> somarFloats(func_get_arg(0), func_get_arg(1));
            }
        } 
        
        private function somarInteiros($a, $b){            
                return $a + $b;
            }
            
        private function somarFloats($a, $b){
            return $a + $b;
        }
    }

    $calculadora = new Calculadora();

    echo $calculadora -> somar(2, 3) . "\n";
    echo $calculadora -> somar(2.5, 3.5) . "\n";
    
?>