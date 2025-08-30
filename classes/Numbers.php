<?php

class Numbers
{
    public int $number;

    public function __construct(int $number)
    {
        $this->number = $number;
    }

    public function getNumber(): int
    {
        return $this->number;
    }

    public function setNumber(int $number): void
    {
        $this->number = $number;
    }


    public function ikireqem_arasi_bosluq(int $number): void
    {
        $num = abs($number);
        if ($num < 10 || $num > 99) {
            echo '[ Tapşırıq 1 ] :' . "Xəta: İkirəqəmli ədəd daxil edin!\n";
        } else {
            $num1 = intdiv($num, 10);
            $num2 = $num % 10;
            echo '<pre> [ Tapşırıq 1 ] : ' . $num1 . "  " . $num2 . '</pre>';
        }

    }


    public function reqemlerin_sayini_hesabla(int $number): int
    {
        if ($number < 0) {
            echo '[ Tapşırıq 1 ] :' . "Xəta: Ədəd mənfi olmamalıdır!\n";
            return 0;
        }
        if ($number === 0) return 1;
        $count = 0;
        while ($number > 0) {
            $number = intdiv($number, 10); // ədədin sonuncu rəqəmini atırıq
            $count++;
        }
        return $count;
    }

    function eded_tersini_tap(int $number): int
    {
        $num_reverse = 0;
        while ($number > 0) {
            $digit = $number % 10;
            $num_reverse = $num_reverse * 10 + $digit;
            $number = intdiv($number, 10);
        }
        return $num_reverse;
    }

    public function reqemlerin_cemi(int $number): int
    {
        $sum = 0;
        while ($number > 0) {
            $digit = $number % 10;
            $sum += $digit;
            $number = intdiv($number, 10);
        }
        return $sum;
    }

    public function polindrom(int $number): int|string
    {
        $original_number = $number;
        $reverse = 0;
        while ($number > 0) {
            $n = $number % 10;
            $reverse = $reverse * 10 + $n;
            $number = intdiv($number, 10);
        }
        if ($original_number === $reverse) {
            return $original_number . ' -> Polindromdur ';
        } elseif ($original_number != $reverse) {
            return $original_number . ' -> Polindrom deyil!';
        }
    }

    public function max_number(int $number): int
    {
        $max = 0;
        while ($number > 0) {
            $digit = $number % 10;
            if ($digit > $max) {
                $max = $digit;
            }
            $number = intdiv($number, 10);
        }
        return $max;
    }

    public function min_number(int $number): int
    {
        $min = 9;
        while ($number > 0) {
            $digit = $number % 10;
            if ($digit < $min) {
                $min = $digit;
            }
            $number = intdiv($number, 10);
        }
        return $min;
    }

    public function artan_sira_ile_cap(int $number): void
    {
        echo '<pre>' . "[ Tapşırıq 8 ] : " . '</pre>';
        for ($i = 1; $i <= $number; $i++) {
            echo "  $i  | ";
        }
    }

    public function cut_tek($number): void
    {
        echo " [ Tapşırıq 9 ] : ";
        $cut_tek = 0;
        while ($number > 0) {
            $digit = $number % 10;
            $cut_tek = $cut_tek * 0 + $digit;
            if ($cut_tek % 2 == 0) {
                echo '<pre>  ' . $cut_tek . "  ->  cütdür" . '</pre>';
            } else {
                echo '<pre>  ' . $cut_tek . "  ->  təkdir" . '</pre>';
            }
            $number = intdiv($number, 10);
        }
    }

    public function ededler_kvadratla_cap(int $number): void{
        echo " [ Tapşırıq 10 ] : ";
        $kvadrat = 0;
        while ($number>0){
            $digit = $number%10;
            $kvadrat = $kvadrat*0+$digit;
            echo '<pre>' . "$kvadrat  kvadratı  ->  " . ($kvadrat*$kvadrat). '</pre>';
            $number = intdiv($number,10);
        }
    }
}
