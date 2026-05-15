<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\AnneeAcademique;
use App\Services\AnneeAcademiqueService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\QueryException;
use Carbon\Carbon;

class AnneeAcademiqueIntegrationTest extends TestCase
{
    use RefreshDatabase;
    
    protected AnneeAcademiqueService $service;
    
    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new AnneeAcademiqueService();
    }
    
    /**
     * TEST 1: Test d'intégration - Cas où toute la création d'une année académique marche
     */
    public function test_integration_creation_annee_academique_reussie()
    {
        // ÉTAPE 1: Préparer les données valides (9 mois)
        $data = [
            'annee_ac' => '2024-2025',
            'statut' => AnneeAcademique::STATUT_BROUILLON,
            'date_debut' => '2024-09-01',
            'date_fin' => '2025-05-31',
        ];
        
        // ÉTAPE 2: Créer l'année via le service
        $annee = $this->service->create($data);
        
        // ÉTAPE 3: Vérifier que l'année est bien en base
        $this->assertDatabaseHas('annee_academiques', [
            'annee_ac' => '2024-2025',
            'statut' => 'brouillon',
        ]);
        
        // Vérifier les dates
        $this->assertEquals('2024-09-01', $annee->date_debut->format('Y-m-d'));
        $this->assertEquals('2025-05-31', $annee->date_fin->format('Y-m-d'));
        
        // ÉTAPE 4: Vérifier que la durée est bien de 9 mois
        $this->assertTrue($annee->estDureeNeufMois());
        $this->assertEquals(9, $annee->getDureeEnMois());
        
        // ÉTAPE 5: Publier l'année
        $anneePubliee = $this->service->publier($annee);
        $this->assertEquals(AnneeAcademique::STATUT_PUBLIE, $anneePubliee->statut);
        
        // ÉTAPE 6: Ouvrir les inscriptions
        $anneeOuverte = $this->service->ouvrirInscriptions($anneePubliee);
        $this->assertEquals(AnneeAcademique::STATUT_OUVERTURE_INSCRIPTION, $anneeOuverte->statut);
        
        // ÉTAPE 7: Vérifier que la date d'ouverture est enregistrée
        $this->assertNotNull($anneeOuverte->date_ouverture_inscription);
        
        // ÉTAPE 8: Vérifier via le modèle directement (pas besoin d'API si route non définie)
        $anneeFromDb = AnneeAcademique::find($annee->id_annee_ac);
        $this->assertEquals('2024-2025', $anneeFromDb->annee_ac);
        $this->assertEquals('ouverture_inscription', $anneeFromDb->statut);
        
        // ÉTAPE 9: Vérifier que tout le workflow fonctionne
        $this->assertFalse($anneeOuverte->estPublie());
        $this->assertFalse($anneeOuverte->estBrouillon());
        $this->assertFalse($anneeOuverte->estLectureSeule());
    }
    
    /**
     * TEST 2: Test d'intégration - Données cohérentes mais l'année ne fait pas 9 mois
     */
    public function test_integration_annee_ne_fait_pas_neuf_mois()
    {
        // Cas A: Durée de 12 mois (trop longue)
        $dataLongue = [
            'annee_ac' => '2024-2025-long',
            'statut' => AnneeAcademique::STATUT_BROUILLON,
            'date_debut' => '2024-09-01',
            'date_fin' => '2025-08-31',
        ];
        
        try {
            $this->service->create($dataLongue);
            $this->fail("Une exception aurait dû être levée pour une durée de 12 mois");
        } catch (\InvalidArgumentException $e) {
            $this->assertStringContainsString("mois", $e->getMessage());
        }
        
        // Vérifier que rien n'a été inséré en base
        $this->assertDatabaseMissing('annee_academiques', [
            'annee_ac' => '2024-2025-long'
        ]);
        
        // Cas B: Durée de 6 mois (trop courte)
        $dataCourte = [
            'annee_ac' => '2024-2025-court',
            'statut' => AnneeAcademique::STATUT_BROUILLON,
            'date_debut' => '2024-09-01',
            'date_fin' => '2025-03-01',
        ];
        
        try {
            $this->service->create($dataCourte);
            $this->fail("Une exception aurait dû être levée pour une durée de 6 mois");
        } catch (\InvalidArgumentException $e) {
            $this->assertStringContainsString("mois", $e->getMessage());
        }
        
        // Cas C: Test via une requête simulée (sans API réelle)
        // On vérifie simplement que la validation fonctionne
        $dataDixMois = [
            'annee_ac' => '2024-2025-dix',
            'statut' => AnneeAcademique::STATUT_BROUILLON,
            'date_debut' => '2024-09-01',
            'date_fin' => '2025-07-01',
        ];
        
        $this->expectException(\InvalidArgumentException::class);
        $this->service->create($dataDixMois);
    }
    
    /**
     * TEST 3: Test d'intégration - Créer une année académique existante (doublon)
     */
    public function test_integration_creation_annee_academique_existante()
    {
        // ÉTAPE 1: Créer une première année
        $data = [
            'annee_ac' => '2024-2025',
            'statut' => AnneeAcademique::STATUT_BROUILLON,
            'date_debut' => '2024-09-01',
            'date_fin' => '2025-05-31',
        ];
        
        $premiereAnnee = $this->service->create($data);
        
        // Vérifier que la première année est bien créée
        $this->assertDatabaseHas('annee_academiques', [
            'annee_ac' => '2024-2025',
            'id_annee_ac' => $premiereAnnee->id_annee_ac
        ]);
        
        // ÉTAPE 2: Tenter de créer la même année (même annee_ac)
        $dataDuplicata = [
            'annee_ac' => '2024-2025',
            'statut' => AnneeAcademique::STATUT_BROUILLON,
            'date_debut' => '2024-09-01',
            'date_fin' => '2025-05-31',
        ];
        
        try {
            $this->service->create($dataDuplicata);
            $this->fail("Une exception aurait dû être levée pour un doublon");
        } catch (\Exception $e) {
            // SQLite: message "UNIQUE constraint failed"
            // MySQL: message "Duplicate entry"
            $message = $e->getMessage();
            $this->assertTrue(
                str_contains($message, "UNIQUE constraint failed") || 
                str_contains($message, "Duplicate entry") ||
                str_contains($message, "Unique violation"),
                "Le message d'erreur devrait indiquer un problème d'unicité: " . $message
            );
        }
        
        // ÉTAPE 3: Vérifier qu'il n'y a toujours qu'une seule année
        $count = AnneeAcademique::where('annee_ac', '2024-2025')->count();
        $this->assertEquals(1, $count);
    }
    
    /**
     * TEST 4: Test d'intégration complet avec le workflow entier
     */
    public function test_integration_workflow_complet_annee_academique()
    {
        // 1. Création
        $data = [
            'annee_ac' => '2025-2026',
            'statut' => AnneeAcademique::STATUT_BROUILLON,
            'date_debut' => '2025-09-01',
            'date_fin' => '2026-05-31',
        ];
        
        $annee = $this->service->create($data);
        
        // 2. Vérification création (via le modèle directement)
        $anneeFromDb = AnneeAcademique::find($annee->id_annee_ac);
        $this->assertEquals('brouillon', $anneeFromDb->statut);
        $this->assertEquals('2025-2026', $anneeFromDb->annee_ac);
        
        // 3. Publication
        $annee = $this->service->publier($annee);
        $this->assertEquals('publie', $annee->statut);
        
        // 4. Vérification après publication
        $annee->refresh();
        $this->assertEquals('publie', $annee->statut);
        
        // 5. Ouverture des inscriptions
        $annee = $this->service->ouvrirInscriptions($annee);
        $this->assertEquals('ouverture_inscription', $annee->statut);
        
        // 6. Fermeture des inscriptions
        $annee = $this->service->fermerInscriptions($annee);
        $this->assertEquals('fermeture_inscription', $annee->statut);
        
        // 7. Clôture
        $annee = $this->service->cloturer($annee);
        $this->assertEquals('cloturee', $annee->statut);
        
        // 8. Vérification finale
        $annee->refresh();
        $this->assertEquals('cloturee', $annee->statut);
        
        // 9. Vérifier que les dates d'inscription sont enregistrées
        $this->assertNotNull($annee->date_ouverture_inscription);
        $this->assertNotNull($annee->date_fermeture_inscription);
    }
    
    
}