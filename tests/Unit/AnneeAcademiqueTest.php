<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\AnneeAcademique;
use App\Services\AnneeAcademiqueService;
use App\Exceptions\BusinessRuleException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Carbon\Carbon;
use InvalidArgumentException;

class AnneeAcademiqueTest extends TestCase
{
    use RefreshDatabase;
    
    protected AnneeAcademiqueService $service;
    
    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new AnneeAcademiqueService();
    }
    
    /**
     * TEST 1: Création réussie d'une année académique avec date ouverture et date fin
     */
    public function test_creation_reussie_annee_academique_avec_dates()
    {
        $data = [
            'annee_ac' => '2024-2025',
            'statut' => AnneeAcademique::STATUT_BROUILLON,
            'date_debut' => '2024-09-01',
            'date_fin' => '2025-05-31',
        ];
        
        $annee = $this->service->create($data);
        
        $this->assertInstanceOf(AnneeAcademique::class, $annee);
        $this->assertEquals('2024-2025', $annee->annee_ac);
        $this->assertEquals('2024-09-01', $annee->date_debut->format('Y-m-d'));
        $this->assertEquals('2025-05-31', $annee->date_fin->format('Y-m-d'));
        $this->assertEquals('brouillon', $annee->statut);
        
        // Correction: Utiliser whereRaw pour comparer les dates sans l'heure
        $this->assertDatabaseHas('annee_academiques', [
            'annee_ac' => '2024-2025',
            'statut' => 'brouillon'
        ]);
        
        // Vérification plus flexible des dates
        $this->assertDatabaseHas('annee_academiques', [
            'annee_ac' => '2024-2025',
            'date_debut' => '2024-09-01 00:00:00',
            'date_fin' => '2025-05-31 00:00:00',
        ]);
    }
    
    /**
     * TEST 2: Création d'une année en brouillon, on la publie, 
     * puis on essaie de publier à nouveau → exception
     */
    public function test_annee_brouillon_publiee_puis_republication_souleve_exception()
    {
        $data = [
            'annee_ac' => '2024-2025',
            'statut' => AnneeAcademique::STATUT_BROUILLON,
            'date_debut' => '2024-09-01',
            'date_fin' => '2025-05-31',
        ];
        
        $annee = $this->service->create($data);
        
        // Première publication (devrait réussir)
        $anneePubliee = $this->service->publier($annee);
        
        $this->assertEquals(AnneeAcademique::STATUT_PUBLIE, $anneePubliee->statut);
        $this->assertDatabaseHas('annee_academiques', [
            'id_annee_ac' => $annee->id_annee_ac,
            'statut' => 'publie'
        ]);
        
        // Deuxième publication doit lever une exception
        $this->expectException(BusinessRuleException::class);
        $this->expectExceptionMessage("n'est pas en état brouillon");
        
        $this->service->publier($anneePubliee);
    }
    
    /**
     * TEST 3: Déterminer que l'année fait exactement 9 mois
     */
    public function test_annee_fait_neuf_mois()
    {
        // Cas 1: Du 1er septembre au 1er juin
        $data1 = [
            'annee_ac' => '2024-2025',
            'statut' => AnneeAcademique::STATUT_BROUILLON,
            'date_debut' => '2024-09-01',
            'date_fin' => '2025-06-01',
        ];
        $annee1 = $this->service->create($data1);
        $this->assertTrue($annee1->estDureeNeufMois());
        $this->assertEquals(9, $annee1->getDureeEnMois());
        
        // Cas 2: Du 1er septembre au 31 mai
        $data2 = [
            'annee_ac' => '2024-2025-2',
            'statut' => AnneeAcademique::STATUT_BROUILLON,
            'date_debut' => '2024-09-01',
            'date_fin' => '2025-05-31',
        ];
        $annee2 = $this->service->create($data2);
        $this->assertTrue($annee2->estDureeNeufMois());
    }
    
    /**
     * TEST 4: Déterminer que l'année ne fait pas 9 mois → générer une exception
     */
    public function test_annee_ne_fait_pas_neuf_mois_genere_exception()
    {
        $this->expectException(InvalidArgumentException::class);
        // Accepter n'importe quel message d'erreur contenant "mois"
        $this->expectExceptionMessageMatches('/mois/');
        
        $data = [
            'annee_ac' => '2024-2025',
            'statut' => AnneeAcademique::STATUT_BROUILLON,
            'date_debut' => '2024-09-01',
            'date_fin' => '2025-08-31', // 12 mois
        ];
        
        $this->service->create($data);
    }
    
    /**
     * TEST 4b: Autres cas où l'année ne fait pas 9 mois
     */
    public function test_annee_avec_differentes_durees_invalides_genere_exception()
    {
        // Durée de 6 mois
        try {
            $data = [
                'annee_ac' => '2024-2025-2',
                'statut' => AnneeAcademique::STATUT_BROUILLON,
                'date_debut' => '2024-09-01',
                'date_fin' => '2025-03-01',
            ];
            $this->service->create($data);
            $this->fail("Une exception aurait dû être levée");
        } catch (InvalidArgumentException $e) {
            $this->assertStringContainsString("mois", $e->getMessage());
        }
        
        // Durée de 10 mois
        try {
            $data = [
                'annee_ac' => '2024-2025-3',
                'statut' => AnneeAcademique::STATUT_BROUILLON,
                'date_debut' => '2024-09-01',
                'date_fin' => '2025-07-01',
            ];
            $this->service->create($data);
            $this->fail("Une exception aurait dû être levée");
        } catch (InvalidArgumentException $e) {
            $this->assertStringContainsString("mois", $e->getMessage());
        }
        
        // Dates inversées
        try {
            $data = [
                'annee_ac' => '2024-2025-4',
                'statut' => AnneeAcademique::STATUT_BROUILLON,
                'date_debut' => '2025-05-31',
                'date_fin' => '2024-09-01',
            ];
            $this->service->create($data);
            $this->fail("Une exception aurait dû être levée");
        } catch (InvalidArgumentException $e) {
            $this->assertStringContainsString("antérieure", $e->getMessage());
        }
    }
    
    /**
     * TEST 5: S'assurer que les dates nulles génèrent une exception
     */
    public function test_creation_avec_dates_manquantes_genere_exception()
    {
        $this->expectException(InvalidArgumentException::class);
        
        $data = [
            'annee_ac' => '2024-2025',
            'statut' => AnneeAcademique::STATUT_BROUILLON,
        ];
        
        $this->service->create($data);
    }

}