
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="galeria.css">
</head>
<body>
   <?php
	
	require_once __DIR__ . '/../../../proyecto6/models/miguel.php';
?>

<h1>MENU </h1>
<div class="galeria">

<?php
	$items = manejoPagina::obtenerImagenesConMeta();
	if(!empty($items)){
		echo '<div class="galeria-grid">' . PHP_EOL;
		foreach($items as $it){
			$file = $it['file'];
		
			$rutaPublica = '/restaurante/' . ltrim($file, '/');
			$src = htmlspecialchars($rutaPublica, ENT_QUOTES, 'UTF-8');
			$title = htmlspecialchars($it['title'], ENT_QUOTES, 'UTF-8');
			$price = htmlspecialchars($it['price'], ENT_QUOTES, 'UTF-8');
			$rawDesc = isset($it['description']) ? trim($it['description']) : '';
			if($rawDesc === ''){
				$rawDesc = "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Praesent vitae eros eget tellus tristique bibendum. Donec rutrum sed sem quis venenatis.";
			}
			$desc = htmlspecialchars($rawDesc, ENT_QUOTES, 'UTF-8');

			echo '<article class="card">';
			echo '<div class="thumb"><img src="' . $src . '" alt="' . $title . '"></div>';
			echo '<div class="meta">';
			echo '<h3>' . $title . '</h3>';
			
		
			
			if(!empty($price) && strtolower(trim($price)) !== 'consultar'){
				if(is_numeric(str_replace(',', '.', $price))){
					echo '<p class="price">$' . $price . '</p>';
				} else {
					echo '<p class="price">' . $price . '</p>';
				}
			}
			
			echo '<button class="btn-view" type="button" '
				. 'data-src="' . $src . '" '
				. 'data-title="' . $title . '" '
				. 'data-desc="' . $desc . '" '
				. 'data-price="' . $price . '">Ver</button>';
			echo '</div>';
			echo '</article>' . PHP_EOL;
		}
		echo '</div>' . PHP_EOL;
	} else {
		echo '<p>No hay imágenes en la galería.</p>' . PHP_EOL;
	}
?>

</div>


<div id="gallery-modal" class="modal" aria-hidden="true">
	<div class="modal-content" role="dialog" aria-modal="true">
		<button class="modal-close" aria-label="Cerrar">&times;</button>
		<div class="modal-body">
			<img id="modal-img" src="" alt="">
			<h3 id="modal-title"></h3>
			<p id="modal-desc"></p>
			<p id="modal-price"></p>
		</div>
	</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
	const modal = document.getElementById('gallery-modal');
	const modalImg = document.getElementById('modal-img');
	const modalTitle = document.getElementById('modal-title');
	const modalDesc = document.getElementById('modal-desc');
	const modalPrice = document.getElementById('modal-price');
	const closeBtn = modal.querySelector('.modal-close');

		function openModal(data){
			modalImg.src = data.src;
			modalImg.alt = data.title;
			modalTitle.textContent = data.title;
			modalDesc.textContent = data.desc;
			
				var priceVal = data.price ? data.price.trim() : '';
				if(!priceVal || priceVal.toLowerCase() === 'consultar'){
					modalPrice.style.display = 'none';
				} else {
					modalPrice.style.display = 'block';
					modalPrice.textContent = '$' + priceVal;
				}
			modal.style.display = 'flex';
			modal.setAttribute('aria-hidden','false');
			document.body.style.overflow = 'hidden';
		}

	function closeModal(){
		modal.style.display = 'none';
		modal.setAttribute('aria-hidden','true');
		document.body.style.overflow = '';
	}

	document.querySelectorAll('.btn-view').forEach(function(btn){
		btn.addEventListener('click', function(){
			const data = {
				src: btn.getAttribute('data-src'),
				title: btn.getAttribute('data-title'),
				desc: btn.getAttribute('data-desc'),
				price: btn.getAttribute('data-price')
			};
			openModal(data);
		});
	});

	closeBtn.addEventListener('click', closeModal);


	modal.addEventListener('click', function(e){
		if(e.target === modal) closeModal();
	});

	
	document.addEventListener('keydown', function(e){
		if(e.key === 'Escape' && modal.style.display === 'flex') closeModal();
	});
});
</script>

</body>
</html>

