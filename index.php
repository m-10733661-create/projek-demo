<!--membuat sambungan ke db-->
<?php
	include('config.php');
?>

<html>
	<head>
	<title>Sistem Maklumat Pekerja</title>
	</head>
	<style>
	h2 {
		text-align: center;
		padding-top: 20px;
	}
	body {
		background-color: #7FFFD4;
	}
	</style>
   

	<body>
	<h2>Senarai Pekerja</h2>
	<center>
	<table border=1 cellpadding=5 cellspacing=0 bgcolor=white>
		<tr>
		<th>ID PEKERJA</th>
		<th>NAMA PEKERJA</th>
		<th>JABATAN</th>
		
		</tr>
	  
		<!--memaparkan rekod staf-->
		<?php
	    
		$papar=mysqli_query($connect, "SELECT * FROM pekerja");
		while($row=mysqli_fetch_array($papar)){
			 
		echo "
		<tr>
			<td>""</td>
			<td>""</td>
			<td>""</td>
			<td>","<a  href=\"padam.php?id_pekerja=".$row['id_pekerja']. "\" Onclick=\"return confirm('Rekod ini akan dihapuskan')\">Padam</td>

				
		</tr>
		";
		
		}
		?>		  
	</table>
	<p><a href="tambah.php"><button name='tambah'type="submit">&#43; TAMBAH PEKERJA</button></a></p>
	
	</center>
	</body>
</html>