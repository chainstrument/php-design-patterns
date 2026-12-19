<?php 

namespace App;

use App\DocumentServiceInterface;

class RealDocumentService implements DocumentServiceInterface {
    public function viewDocument(string $userRole, int $docId): string {
        // Ici on simulerait l'accès à une base de données ou un fichier
        return "Contenu du document #$docId";
    }
}
