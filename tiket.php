<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation de Ticket</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <link rel="stylesheet" href="tiket.css">
</head>
<body>
<div class="bg-slideshow">
    <div class="bg-slide active" style="background-image: url('https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&fit=crop&w=1920&q=80');"></div>
    <div class="bg-slide" style="background-image: url('https://images.unsplash.com/photo-1570125909232-eb263c188f7e?auto=format&fit=crop&w=1920&q=80');"></div>
    <div class="bg-slide" style="background-image: url('https://images.unsplash.com/photo-1518241353330-0f7941c2d9b5?auto=format&fit=crop&w=1920&q=80');"></div>
</div>
<div class="bg-overlay"></div>

<div class="form-container">
    <div class="header-title">
        <a href="ac.php" class="btn-action">↩</a>
        <h2>TRANS_SHAERKA</h2>
        <p>Service de Transport & Réservation de ticket</p>
    </div>

    <form id="reservationForm">
        <div class="form-row">
            <div class="form-group">
                <label for="nom">Nom :</label>
                <input type="text" id="nom" required placeholder="Ex: ILUNGA">
            </div>
            <div class="form-group">
                <label for="postnom">Post-nom :</label>
                <input type="text" id="postnom" required placeholder="Ex: KABANGU">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="prenom">Prénom :</label>
                <input type="text" id="prenom" required placeholder="Ex: Luc">
            </div>
            <div class="form-group">
                <label for="email">Adresse Email :</label>
                <input type="email" id="email" required placeholder="Ex: exemple@mail.com">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="villeDepart">Ville de Départ :</label>
                <select id="villeDepart" required>
                    <option value="">-- Départ --</option>
                    <option value="Kinshasa">Kinshasa</option>
                    <option value="Lubumbashi">Lubumbashi</option>
                    <option value="Goma">Goma</option>
                    <option value="Kisangani">Kisangani</option>
                    <option value="Matadi">Matadi</option>
                </select>
            </div>
            <div class="form-group">
                <label for="villeArrivee">Ville d'Arrivée :</label>
                <select id="villeArrivee" required>
                    <option value="">-- Destination --</option>
                    <option value="Lubumbashi">Lubumbashi</option>
                    <option value="Kinshasa">Kinshasa</option>
                    <option value="Goma">Goma</option>
                    <option value="Kisangani">Kisangani</option>
                    <option value="Matadi">Matadi</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="ticketType">Classe de Voyage :</label>
            <select id="ticketType" required>
                <option value="VIP ($100)">VIP ($100)</option>
                <option value="Standard ($75)">Standard ($75)</option>
                <option value="Économique ($50)">Économique ($50)</option>
            </select>
        </div>

        <div class="momo-instructions">
            <label style="font-weight: 600; font-size: 13px; color: #1e293b;">1. Effectuez le paiement vers l'un de nos comptes :</label>
            <div class="momo-accounts">
                <div class="momo-box mpesa" onclick="selectOperator('M-Pesa', '+243 810 000 000', this)">
                    <strong>M-Pesa</strong>
                    +243 810 000 000
                </div>
                <div class="momo-box airtel" onclick="selectOperator('Airtel Money', '+243 990 000 000', this)">
                    <strong>Airtel Money</strong>
                    +243 990 000 000
                </div>
                <div class="momo-box orange" onclick="selectOperator('Orange Money', '+243 890 000 000', this)">
                    <strong>Orange Money</strong>
                    +243 890 000 000
                </div>
                <div class="momo-box afrimoney" onclick="selectOperator('Africell Money', '+243 900 000 000', this)">
                    <strong>Africell Money</strong>
                    +243 900 000 000
                </div>
            </div>
        </div>

        <input type="hidden" id="selectedOperator" name="selectedOperator">
        <input type="hidden" id="selectedOperatorNum" name="selectedOperatorNum">

        <div class="form-group">
            <label for="idTransaction">2. ID de la Transaction SMS :</label>
            <input type="text" id="idTransaction" required placeholder="Ex: MP82910283.001">
        </div>

        <div class="form-group signature-container">
            <label>Signature du Passager :</label>
            <canvas id="signatureCanvas" class="signature-pad" width="500" height="120"></canvas>
            <button type="button" class="clear-btn" onclick="clearSignature()">Effacer la signature</button>
        </div>
        <button type="submit" class="btn-submit">Valider & Télécharger le Billet TRANS_SHAERKA</button>
        <script>
            document.getElementById('monFormulaireReservation').addEventListener('submit', function(e) {
    e.preventDefault();

    // Récupération automatique des valeurs saisies par l'utilisateur :
    const nom = document.getElementById('inputNom').value;
    const depart = document.getElementById('selectDepart').value;
    const arrivee = document.getElementById('selectArrivee').value;

    // ... puis exécutez la logique d'ajout dynamic au DOM ci-dessus.
});
        </script>
    </form>
</div>

<div id="qrcode" style="display:none;"></div>
<canvas id="watermarkCanvas" width="500" height="300" style="display:none;"></canvas>

<script>
    // --- GESTION DU DIAPORAMA DE FOND ---
    const slides = document.querySelectorAll('.bg-slide');
    let currentSlide = 0;

    setInterval(() => {
        slides[currentSlide].classList.remove('active');
        currentSlide = (currentSlide + 1) % slides.length;
        slides[currentSlide].classList.add('active');
    }, 6000);

    // --- SÉLECTION OPÉRATEUR ---
    function selectOperator(name, num, element) {
        document.querySelectorAll('.momo-box').forEach(box => box.classList.remove('selected'));
        element.classList.add('selected');
        document.getElementById('selectedOperator').value = name;
        document.getElementById('selectedOperatorNum').value = num;
    }

    // --- GESTION DU CANVAS DE SIGNATURE ---
    const canvas = document.getElementById('signatureCanvas');
    const ctx = canvas.getContext('2d');
    let isDrawing = false;

    function initCanvasBackground() {
        ctx.fillStyle = "#ffffff";
        ctx.fillRect(0, 0, canvas.width, canvas.height);
    }
    initCanvasBackground();

    function getCoordinates(e) {
        const rect = canvas.getBoundingClientRect();
        const scaleX = canvas.width / rect.width;
        const scaleY = canvas.height / rect.height;

        if (e.touches && e.touches[0]) {
            return {
                x: (e.touches[0].clientX - rect.left) * scaleX,
                y: (e.touches[0].clientY - rect.top) * scaleY
            };
        }
        return {
            x: (e.clientX - rect.left) * scaleX,
            y: (e.clientY - rect.top) * scaleY
        };
    }

    function startDrawing(e) {
        isDrawing = true;
        const pos = getCoordinates(e);
        ctx.beginPath();
        ctx.moveTo(pos.x, pos.y);
    }

    function draw(e) {
        if (!isDrawing) return;
        const pos = getCoordinates(e);
        ctx.strokeStyle = "#000000";
        ctx.lineWidth = 2.5;
        ctx.lineCap = "round";
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();
    }

    function stopDrawing() {
        isDrawing = false;
    }

    canvas.addEventListener('mousedown', startDrawing);
    canvas.addEventListener('mousemove', draw);
    canvas.addEventListener('mouseup', stopDrawing);
    canvas.addEventListener('mouseleave', stopDrawing);

    canvas.addEventListener('touchstart', (e) => { e.preventDefault(); startDrawing(e); });
    canvas.addEventListener('touchmove', (e) => { e.preventDefault(); draw(e); });
    canvas.addEventListener('touchend', stopDrawing);

    function clearSignature() {
        initCanvasBackground();
    }

    // --- FILIGRANE BUS DANS PDF ---
    function createBusWatermark() {
        const wmCanvas = document.getElementById('watermarkCanvas');
        const wmCtx = wmCanvas.getContext('2d');
        wmCtx.clearRect(0, 0, 500, 300);
        
        wmCtx.strokeStyle = "rgba(203, 213, 225, 0.35)";
        wmCtx.lineWidth = 6;
        
        wmCtx.beginPath();
        wmCtx.roundRect(50, 60, 400, 160, 30);
        wmCtx.stroke();
        
        wmCtx.beginPath();
        wmCtx.roundRect(70, 80, 80, 60, 10);
        wmCtx.roundRect(165, 80, 70, 60, 8);
        wmCtx.roundRect(248, 80, 70, 60, 8);
        wmCtx.roundRect(331, 80, 100, 60, 8);
        wmCtx.stroke();
        
        wmCtx.beginPath();
        wmCtx.arc(80, 180, 12, 0, Math.PI * 2);
        wmCtx.stroke();
        
        wmCtx.beginPath();
        wmCtx.arc(140, 220, 25, 0, Math.PI * 2);
        wmCtx.arc(360, 220, 25, 0, Math.PI * 2);
        wmCtx.stroke();
        
        return wmCanvas.toDataURL('image/png');
    }

    // --- SOUMISSION & GÉNERATION PDF ---
    document.getElementById('reservationForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const operateur = document.getElementById('selectedOperator').value;
        const numOperateur = document.getElementById('selectedOperatorNum').value;

        if (!operateur) {
            alert("Veuillez sélectionner un opérateur Mobile Money en cliquant sur l'une des cartes.");
            return;
        }

        const villeDepart = document.getElementById('villeDepart').value;
        const villeArrivee = document.getElementById('villeArrivee').value;

        if (villeDepart === villeArrivee) {
            alert("La ville de départ et la ville d'arrivée doivent être différentes.");
            return;
        }

        const { jsPDF } = window.jspdf;
        const doc = new jsPDF('p', 'mm', 'a4');

        const nom = document.getElementById('nom').value;
        const postnom = document.getElementById('postnom').value;
        const prenom = document.getElementById('prenom').value;
        const email = document.getElementById('email').value;
        const ticketType = document.getElementById('ticketType').value;
        const idTrans = document.getElementById('idTransaction').value;
        
        const refTicket = 'TCK-' + Math.floor(100000 + Math.random() * 900000);
        const dateEmission = new Date().toLocaleDateString('fr-FR');

        const qrDiv = document.getElementById('qrcode');
        qrDiv.innerHTML = '';
        const qrText = `TRANS_SHAERKA | REF: ${refTicket} | Nom: ${nom} ${postnom} ${prenom} | Trajet: ${villeDepart} -> ${villeArrivee}`;
        
        new QRCode(qrDiv, {
            text: qrText,
            width: 150,
            height: 150
        });

        setTimeout(() => {
            const qrImgData = qrDiv.querySelector('canvas').toDataURL('image/png');
            const watermarkData = createBusWatermark();

            const primaryColor = [30, 58, 138];
            const secondaryColor = [37, 99, 235];
            const accentBg = [241, 245, 249];
            const cardBorder = [203, 213, 225];
            const textDark = [15, 23, 42];
            const textMuted = [100, 116, 139];

            // 1. FILIGRANE BUS
            doc.addImage(watermarkData, 'PNG', 30, 100, 150, 90, undefined, 'FAST');

            // 2. EN-TÊTE
            doc.setFillColor(...primaryColor);
            doc.rect(0, 0, 210, 45, 'F');

            doc.setFillColor(234, 179, 8);
            doc.rect(0, 45, 210, 2, 'F');

            doc.setTextColor(255, 255, 255);
            doc.setFontSize(22);
            doc.setFont("helvetica", "bold");
            doc.text("TRANS_SHAERKA", 15, 22);

            doc.setFontSize(9);
            doc.setFont("helvetica", "normal");
            doc.setTextColor(226, 232, 240);
            doc.text("BILLET DE TRANSPORT VOYAGEURS", 15, 30);

            // Badge Référence
            doc.setFillColor(255, 255, 255);
            doc.roundedRect(135, 10, 60, 25, 4, 4, 'F');
            doc.setFontSize(8);
            doc.setFont("helvetica", "bold");
            doc.setTextColor(...secondaryColor);
            doc.text("RÉFÉRENCE TICKET", 140, 18);
            doc.setFontSize(12);
            doc.setTextColor(...textDark);
            doc.text(refTicket, 140, 28);

            // 3. RUBRIQUE 1 : ITINÉRAIRE
            doc.setFillColor(...accentBg);
            doc.setDrawColor(...cardBorder);
            doc.roundedRect(15, 55, 180, 38, 5, 5, 'FD');

            doc.setFontSize(8);
            doc.setFont("helvetica", "bold");
            doc.setTextColor(...secondaryColor);
            doc.text("1. ITINÉRAIRE DU TRAJET", 22, 65);

            doc.setFontSize(8);
            doc.setTextColor(...textMuted);
            doc.text("DÉPART", 22, 74);
            doc.setFontSize(14);
            doc.setTextColor(...textDark);
            doc.text(villeDepart.toUpperCase(), 22, 83);

            doc.setDrawColor(...secondaryColor);
            doc.setFillColor(...secondaryColor);
            doc.setLineWidth(1);
            doc.line(90, 78, 110, 78);
            doc.triangle(110, 76, 110, 80, 114, 78, 'FD');

            doc.setFontSize(8);
            doc.setTextColor(...textMuted);
            doc.text("DESTINATION", 135, 74);
            doc.setFontSize(14);
            doc.setTextColor(...textDark);
            doc.text(villeArrivee.toUpperCase(), 135, 83);

            // 4. RUBRIQUE 2 : INFORMATIONS PASSAGER
            doc.setFillColor(255, 255, 255);
            doc.roundedRect(15, 100, 180, 42, 5, 5, 'FD');

            doc.setFontSize(8);
            doc.setFont("helvetica", "bold");
            doc.setTextColor(...secondaryColor);
            doc.text("2. INFORMATIONS DU PASSAGER", 22, 110);

            doc.setFontSize(8);
            doc.setTextColor(...textMuted);
            doc.text("NOM ET PRÉNOM :", 22, 121);
            doc.setFontSize(10);
            doc.setTextColor(...textDark);
            doc.text(`${nom.toUpperCase()} ${postnom.toUpperCase()} ${prenom}`, 22, 128);

            doc.setFontSize(8);
            doc.setTextColor(...textMuted);
            doc.text("ADRESSE EMAIL :", 115, 121);
            doc.setFontSize(10);
            doc.setTextColor(...textDark);
            doc.text(email, 115, 128);

            doc.setFontSize(8);
            doc.setTextColor(...textMuted);
            doc.text("CLASSE DE VOYAGE :", 22, 136);
            doc.setFontSize(10);
            doc.setTextColor(...secondaryColor);
            doc.text(ticketType, 60, 136);

            // 5. RUBRIQUE 3 : PAIEMENT
            doc.setFillColor(...accentBg);
            doc.roundedRect(15, 149, 180, 48, 5, 5, 'FD');

            doc.setFontSize(8);
            doc.setFont("helvetica", "bold");
            doc.setTextColor(...secondaryColor);
            doc.text("3. PAIEMENT & TRANSACTION MOBILE MONEY", 22, 159);

            doc.setFontSize(8);
            doc.setTextColor(...textMuted);
            doc.text("OPÉRATEUR :", 22, 169);
            doc.setFontSize(10);
            doc.setTextColor(...textDark);
            doc.text(`${operateur} (${numOperateur})`, 22, 176);

            doc.setFontSize(8);
            doc.setTextColor(...textMuted);
            doc.text("ID TRANSACTION :", 115, 169);
            doc.setFontSize(10);
            doc.setTextColor(...textDark);
            doc.text(idTrans, 115, 176);

            doc.setFontSize(8);
            doc.setTextColor(...textMuted);
            doc.text("STATUT DU PAIEMENT :", 22, 187);

            doc.setFillColor(254, 243, 199);
            doc.roundedRect(60, 182, 55, 7, 3, 3, 'F');
            doc.setFontSize(7);
            doc.setFont("helvetica", "bold");
            doc.setTextColor(180, 83, 9);
            doc.text("EN COURS DE VALIDATION", 63, 187);

            doc.setFontSize(8);
            doc.setTextColor(...textMuted);
            doc.text("DATE ÉMISSION :", 122, 187);
            doc.setTextColor(...textDark);
            doc.text(dateEmission, 150, 187);

            // 6. LIGNE DE DÉCOUPE
            doc.setDrawColor(148, 163, 184);
            doc.setLineDashPattern([2, 2], 0);
            doc.line(15, 205, 195, 205);
            doc.setLineDashPattern([], 0);

            // 7. VALIDATION & SIGNATURE
            doc.setFillColor(255, 255, 255);
            doc.setDrawColor(...cardBorder);
            doc.roundedRect(15, 213, 86, 52, 5, 5, 'FD');
            doc.setFontSize(8);
            doc.setFont("helvetica", "bold");
            doc.setTextColor(...secondaryColor);
            doc.text("VALIDATION SÉCURISÉE", 22, 222);
            doc.addImage(qrImgData, 'PNG', 40, 226, 35, 35);

            doc.setFillColor(255, 255, 255);
            doc.roundedRect(109, 213, 86, 52, 5, 5, 'FD');
            doc.setFontSize(8);
            doc.setFont("helvetica", "bold");
            doc.setTextColor(...secondaryColor);
            doc.text("SIGNATURE DU CLIENT", 116, 222);

            const signatureImgData = canvas.toDataURL('image/png');
            doc.addImage(signatureImgData, 'PNG', 114, 226, 76, 34);

            // 8. PIED DE PAGE
            doc.setFillColor(...primaryColor);
            doc.rect(0, 282, 210, 15, 'F');

            doc.setFontSize(8);
            doc.setFont("helvetica", "normal");
            doc.setTextColor(255, 255, 255);
            doc.text("TRANS_SHAERKA - Bon voyage ! Veuillez vous présenter 30 minutes avant le départ.", 105, 290, { align: "center" });

            doc.save(`Ticket_${refTicket}.pdf`);
        }, 300);
    });
</script>

</body>
</html>