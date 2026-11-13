<?php
	require 'koneksi.php';

	$id = $_GET['id'] ?? '';

	if($id == '' || !ctype_digit($id)){
		echo '<p style="color:red;">!! ID Tidak Valid. !!</p>';
	}else{
		$stmt = mysqli_prepare($conn, 'DELETE FROM menu WHERE id = ?');
		mysqli_stmt_bind_param($stmt, 'i', $id);
		mysqli_stmt_execute($stmt);

		if(mysqli_stmt_affected_rows($stmt)){
			echo "<p>Data berhasil dihapus.</p>";
		}else{
			echo "<p>Data tidak ditemukan.</p>";
		}

	}

	echo '<a href="index.php">kembali</a>';

?>
