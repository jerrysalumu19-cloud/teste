<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TRANS SCHAERKA</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <link rel="stylesheet" href="ac.css">
</head>
<body>
    <div class="slideshow-container">
        <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?q=80&w=1920');"></div>
        <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1570125909232-eb263c188f7e?q=80&w=1920');"></div>
        <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1517649763962-0c623266ddc0?q=80&w=1920');"></div>
    </div>
    <div class="overlay"></div>
    <header>
        <div class="logo">TRANS <span>SCHAERKA</span></div>
        <div class="tagline">L'efficacité c'est nous !</div>
    </header>
    <div class="main-container">
        <aside class="side-panel">
            <div class="panel-block">
                <h3><i class="fa-solid fa-clock"></i> Programme</h3>
                <p>Guichets ouverts du <strong>Lundi au Samedi</strong> de <strong>06h00 à 18h30</strong>.</p>
                <p style="margin-top: 5px; font-size: 12px; color: #eee;">Départs quotidiens programmés dès 07h00.</p>
            </div>
            <div class="panel-block">
                <h3><i class="fa-solid fa-suitcase-rolling"></i> Bagages & Poids</h3>
                <ul>
                    <li>1 bagage en soute inclus (Max <strong>20 kg</strong>).</li>
                    <li>1 petit sac à main autorisé en cabine.</li>
                    <li>Produits dangereux et inflammables strictement interdits.</li>
                </ul>
            </div>
            <div class="panel-block">
                <h3><i class="fa-solid fa-clipboard-check"></i> Embarquement</h3>
                <p>Présence obligatoire à la gare <strong>30 minutes avant le départ</strong> pour le check-in et la vérification des tickets.</p>
            </div>
        </aside>
        <main class="hero-center">
            <h1>Voyagez Avec Confort & Sécurité</h1>
            <p>Découvrez nos lignes VIP, des bus modernes équipés de Wi-Fi, climatisation et sièges inclinables. Réservez votre voyage en quelques clics !</p>
            
            <a href="tiket.php" class="btn-action btn-reserve">
                <i class="fa-solid fa-ticket"></i> Réserver un Ticket
            </a>
        </main>
        <aside class="side-panel">
            <div class="panel-block">
                <h3><i class="fa-solid fa-handshake"></i> Contrats & Partenariats</h3>
                <p>Nous proposons des services de transport sur-mesure pour les entreprises, écoles, et événements privés.</p>
            </div>
            <div class="panel-block">
                <h3><i class="fa-solid fa-file-contract"></i> Services Partenaires</h3>
                <ul>
                    <li>Location de bus VIP avec chauffeur.</li>
                    <li>Abonnements mensuels d'entreprise.</li>
                    <li>Expédition de colis express.</li>
                </ul>
            </div>
            <div class="panel-block">
                <button type="button" class="btn-action btn-contract" onclick="openModal()">
                    <i class="fa-solid fa-envelope"></i> Nous Contacter (Contrat)
                </button>
            </div>
        </aside>
    </div>
    <section class="reviews-section">
        <h2>Voici notre différence qui nous rend efficace</h2>
        <div class="reviews-container">
            <div class="review-card">
                <div class="stars">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                </div>
                <p class="review-text">"Un service impeccable ! Le bus est parti exactement à l'heure, le Wi-Fi à bord fonctionnait très bien."</p>
                <div class="client-avatar">Efficacité Garantie</div>
            </div>
            <div class="review-card">
                <div class="stars">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                </div>
                <p class="review-text">"Réservation en ligne ultra simple. La sécurité sur la route et le professionnalisme des chauffeurs me rassurent."</p>
                <div class="client-avatar">Sécurité Totale</div>
            </div>
            <div class="review-card">
                <div class="stars">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star-half-stroke"></i>
                </div>
                <p class="review-text">"Le meilleur rapport qualité-prix du marché. Bus très propres et personnel très accueillant."</p>
                <div class="client-avatar">Meilleur Service</div>
            </div>
        </div>
    </section>
    <div class="modal" id="contractModal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal()">&times;</span>
            
            <div class="modal-header">
                <i class="fa-solid fa-file-signature modal-icon"></i>
                <h3>Obtention du Contrat</h3>
                <p>Complétez ce formulaire pour valider et gardez votre fichier PDF.</p>
            </div>
            <form id="contractForm" onsubmit="handleFormSubmit(event)">
                <div class="form-section-title">
                    <i class="fa-solid fa-building"></i> 1. Identité du Client / Organisme
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="nom_raison_sociale">Nom complet ou Raison Sociale *</label>
                        <input type="text" id="nom_raison_sociale" name="nom_raison_sociale" placeholder="Ex: Entreprise Sarl / Jean Dupont" required>
                    </div>
                    <div class="form-group">
                        <label for="type_client">Statut *</label>
                        <select id="type_client" name="type_client" required>
                            <option value="" disabled selected>Sélectionner...</option>
                            <option value="Entreprise / Société">Entreprise / Société</option>
                            <option value="Établissement Scolaire">Établissement Scolaire / Uni</option>
                            <option value="Association / ONG">Association / ONG</option>
                            <option value="Particulier">Particulier / Groupe Privé</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Adresse Email *</label>
                        <input type="email" id="email" name="email" placeholder="exemple@domaine.com" required>
                    </div>
                    <div class="form-group">
                        <label for="telephone">Téléphone / WhatsApp *</label>
                        <input type="tel" id="telephone" name="telephone" placeholder="+243 ..." required>
                    </div>
                </div>
                <div class="form-section-title">
                    <i class="fa-solid fa-bus"></i> 2. Détails de la Prestation
                </div>
                <div class="form-group">
                    <label>Sélection rapide du type de prestation</label>
                    <div class="option-cards">
                        <div class="option-card" onclick="selectContractType(this, 'Location ponctuelle')">
                            <i class="fa-solid fa-calendar-day"></i><br>Location Ponctuelle
                        </div>
                        <div class="option-card" onclick="selectContractType(this, 'Abonnement Personnel')">
                            <i class="fa-solid fa-users"></i><br>Transport Personnel
                        </div>
                        <div class="option-card" onclick="selectContractType(this, 'Transport Scolaire')">
                            <i class="fa-solid fa-graduation-cap"></i><br>Sortie Scolaire
                        </div>
                        <div class="option-card" onclick="selectContractType(this, 'Fret / Colis Express')">
                            <i class="fa-solid fa-box"></i><br>Fret / Colis
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="type_contrat">Formule sélectionnée *</label>
                        <select id="type_contrat" name="type_contrat" required>
                            <option value="" disabled selected>Choisie ci-dessus ou sélectionnez...</option>
                            <option value="Location ponctuelle">Location ponctuelle (Événement / Voyage)</option>
                            <option value="Abonnement Personnel">Transport régulier de personnel (Abonnement)</option>
                            <option value="Transport Scolaire">Transport scolaire / Sortie pédagogique</option>
                            <option value="Fret / Colis Express">Contrat régulier de fret / Colis express</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="nombre_passagers">Passagers estimé</label>
                        <input type="number" id="nombre_passagers" name="nombre_passagers" placeholder="Ex: 50" min="1">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="ville_depart">Lieu de Départ *</label>
                        <input type="text" id="ville_depart" name="ville_depart" placeholder="Ville ou adresse" required>
                    </div>
                    <div class="form-group">
                        <label for="ville_destination">Destination / Itinéraire *</label>
                        <input type="text" id="ville_destination" name="ville_destination" placeholder="Ville ou itinéraire" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="date_debut">Date Aller *</label>
                        <input type="date" id="date_debut" name="date_debut" required>
                    </div>
                    <div class="form-group">
                        <label for="date_fin">Date Retour (Optionnel)</label>
                        <input type="date" id="date_fin" name="date_fin">
                    </div>
                </div>
                <div class="form-section-title">
                    <i class="fa-solid fa-pen-nib"></i> 3. Options & Signature
                </div>
                <div class="form-group">
                    <label for="exigences">Besoins particuliers / Instructions</label>
                    <textarea id="exigences" name="exigences" rows="3" placeholder="Précisez les horaires souhaités, options VIP, climatisation, volume de fret..."></textarea>
                </div>
                <div class="form-group">
                    <label>Signature Numérique du demandeur *</label>
                    <div class="signature-container">
                        <canvas id="signatureCanvas" class="signature-pad" height="120"></canvas>
                        <button type="button" class="clear-btn" onclick="clearSignature()"><i class="fa-solid fa-rotate-left"></i> Effacer</button>
                    </div>
                    <input type="hidden" id="signatureData" name="signatureData">
                </div>
                <div class="checkbox-group">
                    <input type="checkbox" id="accept_terms" name="accept_terms" required>
                    <label for="accept_terms">J'atteste la véracité des informations transmises afin d'établir une convention de transport conforme.</label>
                </div>
                <button type="submit" class="btn-submit-form" id="submitBtn">
                    <i class="fa-solid fa-file-pdf"></i> Valider & Télécharger le Contrat (PDF)
                </button>
            </form>
        </div>
    </div>
    <div id="qrcode-temp"></div>
    <footer>
        <p>&copy; 2026 Trans Schaerka - L'efficacité c'est nous.</p>
    </footer>
    <script>
        const slides = document.querySelectorAll('.slide');
        let currentSlide = Math.floor(Math.random() * slides.length);
        slides[currentSlide].classList.add('active');
        setInterval(() => {
            slides[currentSlide].classList.remove('active');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.add('active');
        }, 5000);

        function openModal() {
            document.getElementById('contractModal').style.display = 'flex';
            resizeCanvas();
        }
        function closeModal() {
            document.getElementById('contractModal').style.display = 'none';
        }
        window.addEventListener('click', (event) => {
            const modal = document.getElementById('contractModal');
            if (event.target === modal) {
                closeModal();
            }
        });

        function selectContractType(cardElement, value) {
            document.querySelectorAll('.option-card').forEach(c => c.classList.remove('selected'));
            cardElement.classList.add('selected');
            document.getElementById('type_contrat').value = value;
        }

        const canvas = document.getElementById('signatureCanvas');
        const ctx = canvas.getContext('2d');
        let isDrawing = false;
        let signatureDrawn = false;

        function resizeCanvas() {
            const rect = canvas.parentElement.getBoundingClientRect();
            if (rect.width <= 0) return;

            const previousData = signatureDrawn ? canvas.toDataURL() : '';
            canvas.width = rect.width;
            ctx.lineWidth = 2;
            ctx.lineCap = 'round';
            ctx.strokeStyle = '#1e3a8a';

            if (previousData) {
                const img = new Image();
                img.onload = () => ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                img.src = previousData;
            }
        }
        window.addEventListener('resize', resizeCanvas);

        function getPos(e) {
            const rect = canvas.getBoundingClientRect();
            const clientX = e.touches ? e.touches[0].clientX : e.clientX;
            const clientY = e.touches ? e.touches[0].clientY : e.clientY;
            return {
                x: clientX - rect.left,
                y: clientY - rect.top
            };
        }
        function startDrawing(e) {
            isDrawing = true;
            signatureDrawn = true;
            const pos = getPos(e);
            ctx.beginPath();
            ctx.moveTo(pos.x, pos.y);
        }
        function draw(e) {
            if (!isDrawing) return;
            e.preventDefault();
            const pos = getPos(e);
            ctx.lineTo(pos.x, pos.y);
            ctx.stroke();
        }
        function stopDrawing() {
            if (isDrawing) {
                isDrawing = false;
                document.getElementById('signatureData').value = canvas.toDataURL();
            }
        }
        canvas.addEventListener('mousedown', startDrawing);
        canvas.addEventListener('mousemove', draw);
        canvas.addEventListener('mouseup', stopDrawing);
        canvas.addEventListener('mouseleave', stopDrawing);
        canvas.addEventListener('touchstart', startDrawing, {passive: false});
        canvas.addEventListener('touchmove', draw, {passive: false});
        canvas.addEventListener('touchend', stopDrawing);

        function clearSignature() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            document.getElementById('signatureData').value = '';
            signatureDrawn = false;
        }

        function generateContractPDF(refNum) {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF({
                orientation: 'portrait',
                unit: 'mm',
                format: 'a4'
            });
            const client = document.getElementById('nom_raison_sociale').value || 'N/A';
            const statut = document.getElementById('type_client').value || 'N/A';
            const email = document.getElementById('email').value || 'N/A';
            const tel = document.getElementById('telephone').value || 'N/A';
            const formule = document.getElementById('type_contrat').value || 'N/A';
            const passagers = document.getElementById('nombre_passagers').value || 'Non spécifié';
            const depart = document.getElementById('ville_depart').value || 'N/A';
            const destination = document.getElementById('ville_destination').value || 'N/A';
            const dateAller = document.getElementById('date_debut').value || 'N/A';
            const dateRetour = document.getElementById('date_fin').value || 'N/A';
            const exigences = document.getElementById('exigences').value || 'Aucune consigne particulière.';
            const dateDuJour = new Date().toLocaleDateString('fr-FR');

            doc.setFillColor(30, 58, 138);
            doc.rect(0, 0, 210, 32, 'F');
            doc.setTextColor(255, 193, 7);
            doc.setFont("helvetica", "bold");
            doc.setFontSize(22);
            doc.text("TRANS SCHAERKA", 15, 18);
            doc.setTextColor(255, 255, 255);
            doc.setFontSize(10);
            doc.setFont("helvetica", "italic");
            doc.text("L'efficacité c'est nous !", 15, 25);
            doc.setFont("helvetica", "normal");
            doc.text(`Réf : ${refNum}`, 155, 18);
            doc.text(`Date : ${dateDuJour}`, 155, 25);

            doc.setTextColor(30, 58, 138);
            doc.setFontSize(15);
            doc.setFont("helvetica", "bold");
            doc.text("CONVENTION DE PRESTATION DE TRANSPORT", 105, 42, { align: "center" });
            doc.setDrawColor(30, 58, 138);
            doc.setLineWidth(0.6);
            doc.line(15, 45, 195, 45);

            function drawGridCard(x, y, w, h, title, items) {
                doc.setFillColor(248, 250, 252);
                doc.setDrawColor(203, 213, 225);
                doc.setLineWidth(0.4);
                doc.roundedRect(x, y, w, h, 3, 3, 'FD');
                doc.setFillColor(30, 58, 138);
                doc.roundedRect(x, y, w, 8, 3, 3, 'F');
                doc.rect(x, y + 5, w, 3, 'F');
                doc.setTextColor(255, 255, 255);
                doc.setFontSize(9);
                doc.setFont("helvetica", "bold");
                doc.text(title.toUpperCase(), x + 5, y + 5.5);
                let currentY = y + 13;
                items.forEach(item => {
                    doc.setTextColor(71, 85, 105);
                    doc.setFontSize(8.5);
                    doc.setFont("helvetica", "bold");
                    doc.text(`${item.label} :`, x + 5, currentY);
                    doc.setTextColor(15, 23, 42);
                    doc.setFont("helvetica", "normal");
                    const splitVal = doc.splitTextToSize(String(item.val), w - 10);
                    doc.text(splitVal, x + 5, currentY + 4);
                    currentY += 5 + (splitVal.length * 3.5);
                });
            }

            const colWidth = 87;
            drawGridCard(15, 52, colWidth, 52, "1. Identité du Client", [
                { label: "Nom / Organisme", val: client },
                { label: "Statut / Type", val: statut },
                { label: "Email", val: email },
                { label: "Téléphone", val: tel }
            ]);
            drawGridCard(108, 52, colWidth, 52, "2. Type de Prestation", [
                { label: "Formule Choisie", val: formule },
                { label: "Nombre de Passagers", val: passagers },
                { label: "Société Émettrice", val: "TRANS SCHAERKA SARL" },
                { label: "Statut Contrat", val: "Validé & Signé" }
            ]);
            drawGridCard(15, 110, colWidth, 45, "3. Détails du Trajet", [
                { label: "Lieu de Départ", val: depart },
                { label: "Destination", val: destination },
                { label: "Date Aller", val: dateAller },
                { label: "Date Retour", val: dateRetour }
            ]);
            drawGridCard(108, 110, colWidth, 45, "4. Consignes Spécifiques", [
                { label: "Instructions particulières", val: exigences }
            ]);

            const yPos3 = 162;
            doc.setFillColor(255, 255, 255);
            doc.setDrawColor(30, 58, 138);
            doc.setLineWidth(0.4);
            doc.roundedRect(15, yPos3, 180, 75, 3, 3, 'S');
            doc.setFillColor(239, 246, 255);
            doc.rect(15, yPos3, 180, 8, 'F');
            doc.setTextColor(30, 58, 138);
            doc.setFontSize(9.5);
            doc.setFont("helvetica", "bold");
            doc.text("VALIDATION ET AUTHENTICITÉ DU CONTRAT", 20, yPos3 + 5.5);
            doc.setFontSize(8.5);
            doc.setTextColor(51, 65, 85);
            doc.text("Signature Numérique du Client :", 25, yPos3 + 15);

            const sigData = document.getElementById('signatureData').value;
            if (sigData) {
                doc.addImage(sigData, 'PNG', 25, yPos3 + 18, 65, 25);
            } else {
                doc.setFont("helvetica", "italic");
                doc.text("[Signature Numérique Validée]", 25, yPos3 + 25);
            }

            doc.setDrawColor(226, 232, 240);
            doc.line(105, yPos3 + 12, 105, yPos3 + 68);
            doc.text("Code QR d'Authentification :", 112, yPos3 + 15);

            const qrContainer = document.getElementById("qrcode-temp");
            qrContainer.innerHTML = "";
            const qrText = `TRANS SCHAERKA\nREF: ${refNum}\nCLIENT: ${client}\nTYPE: ${formule}\nTRAJET: ${depart} -> ${destination}\nDATE: ${dateDuJour}`;

            new QRCode(qrContainer, {
                text: qrText,
                width: 100,
                height: 100,
                correctLevel: QRCode.CorrectLevel.H
            });

            setTimeout(() => {
                const qrCanvas = qrContainer.querySelector('canvas');
                if (qrCanvas) {
                    doc.addImage(qrCanvas.toDataURL("image/png"), 'PNG', 112, yPos3 + 18, 32, 32);
                }
                doc.setFontSize(7.5);
                doc.setTextColor(100, 116, 139);
                doc.setFont("helvetica", "italic");
                doc.text("Scannez ce QR Code pour vérifier", 112, yPos3 + 55);
                doc.text("l'authenticité de cette convention.", 112, yPos3 + 59);

                doc.setFillColor(30, 58, 138);
                doc.rect(0, 282, 210, 15, 'F');
                doc.setTextColor(255, 255, 255);
                doc.setFontSize(8);
                doc.setFont("helvetica", "normal");
                doc.text("TRANS SCHAERKA SARL - Service Client & Réservations - Email : contact@trans-schaerka.com", 105, 289, { align: "center" });
                doc.save(`Contrat_TransSchaerka_${client.replace(/[^a-zA-Z0-9]/g, '_')}.pdf`);
            }, 300);
        }

        function handleFormSubmit(e) {
            e.preventDefault();
            if (!signatureDrawn) {
                alert("Veuillez apposer votre signature numérique avant de valider.");
                return;
            }
            const form = document.getElementById('contractForm');
            if (!form.reportValidity()) return;

            document.getElementById('signatureData').value = canvas.toDataURL();

            const btn = document.getElementById('submitBtn');
            const originalHtml = btn.innerHTML;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Enregistrement...';
            btn.disabled = true;

            const refNum = 'CTR-' + Math.floor(100000 + Math.random() * 900000);
            const formData = new FormData(form);
            formData.append('reference_contrat', refNum);

            fetch('save_contrat.php', {
                method: 'POST',
                body: formData
            })
            .then(async (res) => {
                const text = await res.text();
                if (!res.ok) {
                    throw new Error(text || 'Erreur serveur');
                }
                generateContractPDF(refNum);
                closeModal();
            })
            .catch((err) => {
                alert("Erreur lors de l'envoi du contrat : " + (err.message || 'réseau'));
            })
            .finally(() => {
                btn.innerHTML = originalHtml;
                btn.disabled = false;
            });
        }
    </script>
</body>
</html>