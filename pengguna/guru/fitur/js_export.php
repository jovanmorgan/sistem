 <!-- Link html2pdf.js -->
 <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
 <script>
     document.addEventListener("DOMContentLoaded", () => {
         const dateElement = document.getElementById("date");
         const today = new Date();
         const day = today.getDate();
         const month = today.getMonth() + 1; // Januari adalah 0
         const year = today.getFullYear();

         const months = [
             "Januari",
             "Februari",
             "Maret",
             "April",
             "Mei",
             "Juni",
             "Juli",
             "Agustus",
             "September",
             "Oktober",
             "November",
             "Desember",
         ];
         const formattedDate = `${day} ${months[month - 1]} ${year}`;

         dateElement.textContent = `Kupang, ${formattedDate}`;
     });

     document.getElementById("downloadPDF").addEventListener("click", function() {
         const element = document.getElementById("pdfContent"); // Ambil elemen konten PDF

         // Opsi untuk PDF
         const opt = {
             margin: 1, // margin dalam cm
             filename: "Laporan <?php echo $page_title; ?>.pdf", // Ganti dengan nama file yang diinginkan
             image: {
                 type: "jpeg",
                 quality: 0.98,
             },
             html2canvas: {
                 scale: 2,
             },
             jsPDF: {
                 unit: "cm",
                 format: "a4",
                 orientation: "landscape",
             }, // Format A4 dengan orientasi landscape
         };

         // Menghasilkan PDF dari elemen
         html2pdf().from(element).set(opt).save();
     });
 </script>