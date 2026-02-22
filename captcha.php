<?php

	function generate_code() 
	{    
		  $chars = 'abdefhknrstyz23456789'; // Задаем символы, используемые в капче. Разделитель использовать не надо.
		  $length = rand(4, 7); // Задаем длину капчи, в нашем случае - от 4 до 7
		  $numChars = strlen($chars); // Узнаем, сколько у нас задано символов
		  $str = '';
		  for ($i = 0; $i < $length; $i++) {
			$str .= substr($chars, rand(1, $numChars) - 1, 1);
		  } // Генерируем код

		// Перемешиваем, на всякий случай
			$array_mix = preg_split('//', $str, -1, PREG_SPLIT_NO_EMPTY);
			srand ((float)microtime()*1000000);
			shuffle ($array_mix);
		// Возвращаем полученный код
		return implode("", $array_mix);
	}

	function create_img(){
		$captcha = generate_code();
		$_SESSION["captcha"] = $captcha;

		$im = new Imagick();
		$draw = new ImagickDraw();

		$color = 'rgba(' . rand(1, 100) . '%, ' . rand(1, 100) . '%, ' . rand(1, 100) . '%, 1.0)';
		$draw->setFillColor(new ImagickPixel($color));
		$draw->setFontSize(50);

		$matrix = $im->queryFontMetrics($draw, $captcha);
		$draw->annotation(0, 40, $captcha);
		$im->newImage($matrix['textWidth'], $matrix['textHeight'], new ImagickPixel('white'));

		$linenum = 5;
		for ($i=0; $i<$linenum; $i++)
		{
			$strokeColor = new ImagickPixel();
			$strokeColor->setColor($color);
			$draw->setStrokeColor($strokeColor);
			$draw->setStrokeWidth(3);  
			$draw->line(rand(0, 20), rand(1, 50), rand(150, 180), rand(1, 50));
		}

		$im->drawImage($draw);

		$im->setImageFormat('jpeg');

		return '<img src="data:image/jpg;base64,'.base64_encode($im->getImageBlob()).'" alt="" />';
	}

?>  