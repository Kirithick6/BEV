<?php
		function BGSetImage($imagedPath)
		{
			// Load the transparent image
			$transparentImage = imagecreatefrompng($imagedPath);

			// Get the dimensions of the image
			$width = imagesx($transparentImage);
			$height = imagesy($transparentImage);

			// Create a new image with a white background
			$newImage = imagecreatetruecolor($width, $height);
			$white = imagecolorallocate($newImage, 255, 255, 255); // White color

			// Fill the new image with white
			imagefill($newImage, 0, 0, $white);

			// Copy the transparent image onto the new image with white background
			imagecopy($newImage, $transparentImage, 0, 0, 0, 0, $width, $height);

			// Save the new image with white background
			imagejpeg($newImage, $imagedPath);

			// Free up memory
			imagedestroy($transparentImage);
			imagedestroy($newImage);
		}
		
?>