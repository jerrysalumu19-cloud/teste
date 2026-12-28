<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservations & Confirmation de Départ</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.min.js"></script>
    <link rel="stylesheet" href="re.css">
</head>
<body>
<div class="dashboard-container">
    <div class="card">
        <div class="card-header">
            <h2>📥 Boîte de Réception</h2>
            <small id="inbox-count" style="color: #94a3b8;">0 demande</small>
        </div>
        <ul class="inbox-list" id="inboxList">
        </ul>
    </div>
    <div class="card">
        <div class="card-header">
            <h2>📋 Traitement & Validation du Départ</h2>
            <small style="color: #38bdf8;" id="selectedRef">Dossier: --</small>
        </div>
        <form id="agencyForm" onsubmit="generateDepartureTicket(event)">
            <div class="form-grid">
                <div class="form-group">
                    <label>Nom du Passager / Client</label>
                    <input type="text" id="clientName" name="client_name" placeholder="Entrez le nom du client" required>
                </div>
                <div class="form-group">
                    <label>Téléphone Client</label>
                    <input type="text" id="clientPhone" name="client_phone" placeholder="Ex: +243810000000" required>
                </div>
                <div class="form-group full-width" style="background: rgba(255,255,255,0.05); padding: 10px; border-radius: 8px;">
                    <label style="color: #38bdf8;">📁 Importer un document Client (PDF, Contrat scanné ou Image)</label>
                    <input type="file" id="clientPdfFile" name="client_document" accept="application/pdf, image/*" onchange="handleFileUpload(event)">
                    <small id="fileStatus" style="color: #94a3b8; font-size: 11px; margin-top: 4px;">Aucun document joint pour le moment.</small>
                </div>
                <div class="form-group">
                    <label>Ville de Départ</label>
                    <input type="text" id="departureCity" name="departure_city" value="Lubumbashi" required>
                </div>
                <div class="form-group">
                    <label>Lieu de Destination</label>
                    <input type="text" id="arrivalCity" name="arrival_city" value="Kinshasa" required>
                </div>
                <div class="form-group">
                    <label>Jour de Départ</label>
                    <input type="date" id="departureDate" name="departure_date" required>
                </div>
                <div class="form-group">
                    <label>Heure de Départ</label>
                    <input type="time" id="departureTime" name="departure_time" required>
                </div>
                <div class="form-group">
                    <label>Siège / Place Assignée</label>
                    <input type="text" id="seatNumber" name="seat_number" placeholder="Ex: Place N° 12B" required>
                </div>
                <div class="form-group">
                    <label>Porte / Quai d'Embarquement</label>
                    <input type="text" id="gateNumber" name="gate_number" placeholder="Ex: Porte 02" required>
                </div>
                <div class="form-group full-width">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <label>Signature & Cachet de l'Agent d'Agence</label>
                        <button type="button" class="btn-danger" onclick="clearAgencySignature()">Effacer</button>
                    </div>
                    <div class="signature-area">
                        <canvas id="agencyCanvas"></canvas>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-success" id="submitDepartureBtn" style="width: 100%; margin-top: 20px;">
                🎓 Valider & Imprimer le Document PDF (Multi-pages)
            </button>
        </form>
    </div>
</div>
<div id="pdf-template">
    <div id="pdfContent">
        <div class="pdf-page">
            <div class="pdf-card-container">
                <div class="pdf-header-box">
                    <div class="pdf-brand">
                        <h1>TRANS_SHAERKA</h1>
                        <span>Confirmation Officielle d'Embarquement</span>
                    </div>
                    <div class="pdf-ticket-badge">
                        <span class="ref" id="pdfTicketRef">#CONF-000</span>
                        <span class="date" id="pdfIssueDate">Délivré le: --/--/----</span>
                    </div>
                </div>
                
                <div class="pdf-box">
                    <div class="pdf-box-title">🗺️ Itinéraire de Voyage</div>
                    <div class="route-display">
                        <div class="route-city">
                            <span class="label">Départ</span>
                            <div class="value" id="pdfDepCity">Lubumbashi</div>
                        </div>
                        <div class="route-arrow">➔</div>
                        <div class="route-city">
                            <span class="label">Destination</span>
                            <div class="value" id="pdfArrCity">Kinshasa</div>
                        </div>
                    </div>
                </div>
                <div class="pdf-grid-2">
                    <div class="pdf-box">
                        <div class="pdf-box-title">👤 Informations Passager</div>
                        <div class="pdf-field">
                            <span class="lbl">Nom Complet :</span>
                            <span class="val" id="pdfClientName">--</span>
                        </div>
                        <div class="pdf-field" style="margin-top: 10px;">
                            <span class="lbl">Téléphone :</span>
                            <span class="val" id="pdfClientPhone">--</span>
                        </div>
                    </div>
                    <div class="pdf-box">
                        <div class="pdf-box-title">📅 Date & Horaires</div>
                        <div class="pdf-field">
                            <span class="lbl">Date de Départ :</span>
                            <span class="val" id="pdfDepDate">--</span>
                        </div>
                        <div class="pdf-field" style="margin-top: 10px;">
                            <span class="lbl">Heure d'Embarquement :</span>
                            <span class="val" id="pdfDepTime" style="color: #ef4444;">--</span>
                        </div>
                    </div>
                </div>
                <div class="pdf-grid-2">
                    <div class="pdf-box">
                        <div class="pdf-box-title">🪑 Siège & Quai</div>
                        <div class="pdf-grid-2">
                            <div class="pdf-field">
                                <span class="lbl">N° de Siège :</span>
                                <span class="val" id="pdfSeat">--</span>
                            </div>
                            <div class="pdf-field">
                                <span class="lbl">Porte / Quai :</span>
                                <span class="val" id="pdfGate">--</span>
                            </div>
                        </div>
                        <div style="margin-top: 15px;">
                            <span class="lbl" style="margin-bottom: 4px;">Statut du Billet :</span>
                            <span class="status-pill">✓ CONFIRMÉ & PAYÉ</span>
                        </div>
                    </div>
                    <div class="pdf-box" style="display: flex; flex-direction: column; align-items: center; justify-content: center;">
                        <div id="ticketQrCode"></div>
                        <span style="font-size: 9px; color: #64748b; margin-top: 6px;">Scannez pour contrôle de sécurité</span>
                    </div>
                </div>
                <div class="pdf-footer-box">
                    <div style="max-width: 60%;">
                        <strong style="font-size: 11px; color: #0f172a;">Instructions au passager :</strong>
                        <p style="font-size: 10px; color: #64748b; margin: 4px 0 0 0; line-height: 1.4;">
                            • Veuillez vous présenter au quai 30 minutes avant l'heure de départ.<br>
                            • Ce document ainsi qu'une pièce d'identité valide sont obligatoires à l'embarquement.
                        </p>
                    </div>
                    <div class="signature-box">
                        <span style="display: block; font-size: 9px; font-weight: bold; color: #64748b; margin-bottom: 4px;">Validation Agence</span>
                        <img id="pdfAgencySigImg" src="" alt="Signature Agence">
                    </div>
                </div>
            </div>
        </div>
        <!-- PAGE 2 : ANNEXE DOCUMENT CLIENT AVEC SAUT DE PAGE FORCE -->
        <div class="pdf-page page-break">
            <div class="pdf-card-container">
                <div class="pdf-box annex-box">
                    <div class="pdf-box-title">📎 Piece Jointe / Document de Réservation Annexé</div>
                    <div class="annex-content-container" id="annexRenderArea">
                        <small style="color: #94a3b8; font-size: 12px;" id="noDocNotice">Aucune pièce jointe annexée.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.worker.min.js';
    const canvas = document.getElementById('agencyCanvas');
    const ctx = canvas.getContext('2d');
    let isDrawing = false;
    let hasSignature = false;
    let currentDossierRef = '';

    function initCanvas() {
        const rect = canvas.getBoundingClientRect();
        canvas.width = rect.width;
        canvas.height = 110;
        ctx.lineWidth = 2;
        ctx.lineCap = 'round';
        ctx.strokeStyle = "#000000";
    }
    window.addEventListener('load', initCanvas);
    window.addEventListener('resize', initCanvas);

    function getPos(e) {
        const rect = canvas.getBoundingClientRect();
        const clientX = e.touches ? e.touches[0].clientX : e.clientX;
        const clientY = e.touches ? e.touches[0].clientY : e.clientY;
        return { x: clientX - rect.left, y: clientY - rect.top };
    }
    canvas.addEventListener('mousedown', (e) => { isDrawing = true; hasSignature = true; const p = getPos(e); ctx.beginPath(); ctx.moveTo(p.x, p.y); });
    canvas.addEventListener('mousemove', (e) => { if (isDrawing) { const p = getPos(e); ctx.lineTo(p.x, p.y); ctx.stroke(); } });
    canvas.addEventListener('mouseup', () => isDrawing = false);
    canvas.addEventListener('mouseleave', () => isDrawing = false);
    canvas.addEventListener('touchstart', (e) => { isDrawing = true; hasSignature = true; const p = getPos(e); ctx.beginPath(); ctx.moveTo(p.x, p.y); e.preventDefault(); }, {passive: false});
    canvas.addEventListener('touchmove', (e) => { if (isDrawing) { const p = getPos(e); ctx.lineTo(p.x, p.y); ctx.stroke(); } e.preventDefault(); }, {passive: false});
    canvas.addEventListener('touchend', () => isDrawing = false);

    function clearAgencySignature() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        hasSignature = false;
    }

    function loadClientData(ref, name, email, phone, ticketType, dep, arr, type, evt) {
        currentDossierRef = ref;
        document.getElementById('selectedRef').innerText = "Dossier: " + ref;
        document.getElementById('clientName').value = name;
        document.getElementById('clientPhone').value = phone;
        document.getElementById('departureCity').value = dep;
        document.getElementById('arrivalCity').value = arr;
        document.querySelectorAll('.inbox-item').forEach(item => item.classList.remove('active'));
        if (evt && evt.currentTarget) {
            evt.currentTarget.classList.add('active');
        }
    }

    let lastCount = 0;
    function refreshInbox() {
        fetch('get_inbox.php')
            .then(response => response.text())
            .then(html => {
                const list = document.getElementById('inboxList');
                const temp = document.createElement('ul');
                temp.innerHTML = html;
                const currentCount = temp.querySelectorAll('.inbox-item').length;
                list.innerHTML = html;
                document.getElementById('inbox-count').innerText =
                    currentCount + (currentCount > 1 ? ' demandes' : ' demande');
                if (lastCount > 0 && currentCount > lastCount) {
                    document.title = '(' + (currentCount - lastCount) + ') Nouvelle demande !';
                    alert('🔔 Nouvelle réservation ou contrat reçu !');
                }
                lastCount = currentCount;
            })
            .catch(err => console.error('Erreur chargement boîte de réception:', err));
    }

    window.addEventListener('load', () => {
        refreshInbox();
        setInterval(refreshInbox, 5000);
    });

    let uploadedFile = null;
    function handleFileUpload(event) {
        uploadedFile = event.target.files[0];
        const statusElem = document.getElementById('fileStatus');
        const renderArea = document.getElementById('annexRenderArea');
        renderArea.innerHTML = "";
        if (uploadedFile) {
            statusElem.innerText = `📄 Document prêt : ${uploadedFile.name} (${(uploadedFile.size / 1024).toFixed(1)} KB)`;
            statusElem.style.color = "#38bdf8";
            const fileReader = new FileReader();
            if (uploadedFile.type === "application/pdf") {
                fileReader.onload = function() {
                    const typedarray = new Uint8Array(this.result);
                    pdfjsLib.getDocument(typedarray).promise.then(pdf => {
                        pdf.getPage(1).then(page => {
                            const viewport = page.getViewport({ scale: 1.5 });
                            const pdfCanvas = document.createElement('canvas');
                            const context = pdfCanvas.getContext('2d');
                            pdfCanvas.height = viewport.height;
                            pdfCanvas.width = viewport.width;
                            page.render({ canvasContext: context, viewport: viewport }).promise.then(() => {
                                renderArea.appendChild(pdfCanvas);
                            });
                        });
                    });
                };
                fileReader.readAsArrayBuffer(uploadedFile);
            } else if (uploadedFile.type.startsWith("image/")) {
                fileReader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    renderArea.appendChild(img);
                };
                fileReader.readAsDataURL(uploadedFile);
            }
        } else {
            statusElem.innerText = "Aucun document joint.";
            renderArea.innerHTML = '<small style="color: #94a3b8; font-size: 12px;">Aucune pièce jointe annexée.</small>';
        }
    }

    function generateDepartureTicket(e) {
        e.preventDefault();
        if (!hasSignature) {
            alert("Veuillez apposer la signature de l'agence pour valider le ticket.");
            return;
        }

        const btn = document.getElementById('submitDepartureBtn');
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '⏳ Enregistrement...';

        const form = document.getElementById('agencyForm');
        const formData = new FormData(form);
        formData.append('dossier_ref', currentDossierRef);
        formData.append('signature_data', canvas.toDataURL());

        const clientName = document.getElementById('clientName').value;
        const clientPhone = document.getElementById('clientPhone').value;
        const depCity = document.getElementById('departureCity').value;
        const arrCity = document.getElementById('arrivalCity').value;
        const depDate = document.getElementById('departureDate').value;
        const depTime = document.getElementById('departureTime').value;
        const seat = document.getElementById('seatNumber').value;
        const gate = document.getElementById('gateNumber').value;
        const ticketRef = "CONF-" + Math.floor(100000 + Math.random() * 900000);
        const issueDate = new Date().toLocaleDateString('fr-FR');

        fetch('save_confirmation.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.text())
        .finally(() => {
            document.getElementById('pdfTicketRef').innerText = "#" + ticketRef;
            document.getElementById('pdfIssueDate').innerText = "Délivré le: " + issueDate;
            document.getElementById('pdfClientName').innerText = clientName;
            document.getElementById('pdfClientPhone').innerText = clientPhone;
            document.getElementById('pdfDepCity').innerText = depCity;
            document.getElementById('pdfArrCity').innerText = arrCity;
            document.getElementById('pdfDepDate').innerText = depDate;
            document.getElementById('pdfDepTime').innerText = depTime;
            document.getElementById('pdfSeat').innerText = seat;
            document.getElementById('pdfGate').innerText = gate;

            const qrContainer = document.getElementById('ticketQrCode');
            qrContainer.innerHTML = "";
            new QRCode(qrContainer, {
                text: `TICKET:${ticketRef}|PASSAGER:${clientName}|TRAJET:${depCity}-${arrCity}|DATE:${depDate} ${depTime}|PLACE:${seat}`,
                width: 85,
                height: 85
            });

            document.getElementById('pdfAgencySigImg').src = canvas.toDataURL();
            const pdfElement = document.getElementById('pdf-template');
            pdfElement.style.display = 'block';

            const opt = {
                margin: 0,
                filename: `Ticket_Embarquement_${ticketRef}.pdf`,
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2, scrollY: 0, useCORS: true },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
                pagebreak: { mode: ['css', 'legacy'] }
            };

            html2pdf().set(opt).from(document.getElementById('pdfContent')).save().then(() => {
                pdfElement.style.display = 'none';
                btn.disabled = false;
                btn.innerHTML = originalText;
                alert(`✅ Document PDF multi-pages (${ticketRef}) téléchargé avec succès !`);
            });
        });
    }
</script>
</body>
</html>