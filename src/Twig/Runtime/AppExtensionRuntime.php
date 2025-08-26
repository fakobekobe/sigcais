<?php

namespace App\Twig\Runtime;

use Twig\Extension\RuntimeExtensionInterface;
use Twig\Environment as TwigE;
use Symfony\Component\Form\FormView;
use App\Repository\ConfigurationRepository;
use App\Repository\AnneescolaireRepository;
use App\Entity\Configuration;
use Symfony\Component\HttpFoundation\RequestStack;

class AppExtensionRuntime implements RuntimeExtensionInterface
{
  public function __construct(
    private TwigE $twig,
    private ConfigurationRepository $configurationRepository,
    private AnneescolaireRepository $anneescolaireRepository,
    private RequestStack $request,
  ) {}

  public function app_modal_btn(FormView $form, string $titre, string $nomFormulaire = "form", string $nomModal = 'ajouter'): string
  {
    $nomBTN = ucfirst(string: $nomModal);
    return <<<HTML
    <!-- Modal -->
    <div class="modal fade" id="{$nomModal}Backdrop" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="{$nomModal}BackdropLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="{$nomModal}BackdropLabel">$titre</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="close-form">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">

            {$this->getForm(form: $form, nomFormulaire: $nomFormulaire)}

          </div>
          <div class="modal-footer justify-content-center">
            <button type="button" class="btn btn-secondary btn-sm" id="{$nomModal}" name="{$nomModal}">              
              <i class="typcn typcn-plus"></i>
              {$nomBTN}
            </button>
            <button type="button" class="btn btn-primary btn-sm" id="annuler{$nomModal}" data-dismiss="modal">
              <i class="typcn typcn-delete"></i> 
              Annuler
            </button>
          </div>
        </div>
      </div>
    </div>
    <!-- Fin Modal -->

HTML;
  }

  private function getForm(FormView $form, string $nomFormulaire): string
  {
    return $this->twig->render(name: "_includes/". $nomFormulaire .".html.twig", context: ["form" => $form]);
  }

  public function app_modal_show(string $titre, string $html = "getHTMLGroupe"): string
  {
    return <<<HTML
    <!-- Modal -->
    <div class="modal fade" id="afficherBackdrop" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="afficherBackdropLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header bg-light">
            <h4 class="modal-title text-primary" id="afficherBackdropLabel">$titre</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="close-form">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">

            {$this->$html()}

          </div>
          <div class="modal-footer justify-content-center bg-light">
            <button type="button" class="btn btn-primary btn-sm" id="annulerafficher" data-dismiss="modal">
              <i class="typcn typcn-input-checked"></i> 
              Fermer
            </button>
          </div>
        </div>
      </div>
    </div>
    <!-- Fin Modal -->

HTML;
  }

  /**
   * app_configuration permet de retourner la dénomination et l'année scolaire en cours
   * @return array<string|null>
   */
  public function app_configuration() : Array
  {    
    $denomination = $this->configurationRepository->new();  
    $data['denomination'] = $denomination->getId() ? $denomination->getDenomination() : 'ECOLE';
    $anneescolaire = $this->anneescolaireRepository->getAnneeScolaireEnCours(request: $this->request); 
    $data['anneescolaire'] = $anneescolaire->getId() ? $anneescolaire->getAnnee() : '0000-0000';
    return $data;
  }

  private function getHTMLGroupe(): string
  {
    return <<<HTML
    <div class="row">
              <div class="col-lg-6 text-right">
                  <h5>
                    Nom complet :
                  </h5>
              </div>
              <div class="col-lg-6">
                <h5 id="d-nomcomplet">
                  </h5>
              </div>
            </div>

            <div class="row">
              <div class="col-lg-6 text-right">
                  <h5>
                    Email :
                  </h5>
              </div>
              <div class="col-lg-6">
                <h5 id="d-email">
                  </h5>
              </div>
            </div>

            <div class="row">
              <div class="col-lg-6 text-right">
                  <h5>
                    Est actif :
                  </h5>
              </div>
              <div class="col-lg-6">
                <h5 id="d-actif">
                  </h5>
              </div>
            </div>

            <div class="row">
              <div class="col-lg-6 text-right">
                  <h5>
                    Est vérifié :
                  </h5>
              </div>
              <div class="col-lg-6">
                <h5 id="d-verifie">
                  </h5>
              </div>
            </div>

            <div class="row">
              <div class="col-lg-6 text-right">
                  <h5>
                    Groupes :
                  </h5>
              </div>
              <div class="col-lg-6">
                <p id="d-groupe" class="m-0 p-0">
                </p>
              </div>
            </div>
HTML;
  }

  private function getHTMLUtilisateur(): string
  {
    return <<<HTML
    <div class="row">
              <div class="col-lg-6 text-right">
                  <h5>
                    Groupe :
                  </h5>
              </div>
              <div class="col-lg-6">
                <h5 id="d-nom">
                  </h5>
              </div>
            </div>

            <div class="row">
              <div class="col-lg-6 text-right">
                  <h5>
                    Nombre d'utilisateurs :
                  </h5>
              </div>
              <div class="col-lg-6">
                <h5 id="d-nombre">
                  </h5>
              </div>
            </div>

            <div class="row">
              <div class="col-lg-6 text-right">
                  <h5>
                    Utilisateurs :
                  </h5>
              </div>
              <div class="col-lg-6">
                <p id="d-utilisateur" class="m-0 p-0">
                </p>
              </div>
            </div>
HTML;
  }

}
