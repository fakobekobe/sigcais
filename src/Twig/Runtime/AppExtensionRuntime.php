<?php

namespace App\Twig\Runtime;

use Twig\Extension\RuntimeExtensionInterface;
use Twig\Environment as TwigE;
use Symfony\Component\Form\FormView;

class AppExtensionRuntime implements RuntimeExtensionInterface
{
  public function __construct(
    private TwigE $twig,
  ) {}

  public function app_modal_btn(string $nomModal, FormView $form): string
  {
    return <<<HTML
    <!-- Modal -->
    <div class="modal fade" id="{$nomModal}Backdrop" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="ajouterBackdropLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="ajouterBackdropLabel">Ajouter une année scolaire</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">

            {$this->getForm(form: $form)}

          </div>
          <div class="modal-footer justify-content-center">
            <button type="button" class="btn btn-secondary btn-sm" id="ajouter" name="ajouter">              
              <i class="typcn typcn-plus"></i>
              Ajouter
            </button>
            <button type="button" class="btn btn-primary btn-sm" id="annulerajouter" data-dismiss="modal">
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

  private function getForm(FormView $form): string
  {
    return $this->twig->render(name: "anneescolaire/form.html.twig", context: ["form" => $form]);
  }

}
