<?php

namespace App\Twig\Runtime;

use Twig\Extension\RuntimeExtensionInterface;
use Twig\Environment as TwigE;
use App\Repository\AnneescolaireRepository;
use Symfony\Component\Form\FormFactoryInterface;
use App\Form\AnneescolaireTypeForm;
use Symfony\Component\Form\FormView;

class AppExtensionRuntime implements RuntimeExtensionInterface
{
  public function __construct(
    private TwigE $twig,
    //private AnneescolaireRepository $anneeRepo,
    //private FormFactoryInterface $formFactory
  ) 
  {
    // Inject dependencies if needed
  }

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
                                <!--form action="/anneescolaire" method="post" id="formajouter">
                                      <div class="form-row mb-3">
                                          <input type="text" class="form-control" name="nom" id="nomajouter" placeholder="Nom" autocomplete="off" required>
                                          <div class="invalid-feedback" id="invalidnomajouter">
                                          </div>
                                      </div>
                                  </form--> 
                                  {$this->getForm(form: $form)}
                                
                              </div>
                              <div class="modal-footer justify-content-center">
                                <button type="button" class="btn btn-primary" id="ajouter" name="ajouter">Ajouter <i class="fas fa-plus"></i></button>
                                <button type="button" class="btn btn-secondary" id="annulerajouter" data-dismiss="modal">Annuler</button>
                            </div>
                            </div>
                          </div>
                        </div>
                        <!-- Fin Modal -->

        HTML;
  }

  private function getForm(FormView $form): string
  {
    //$anneescolaire = $this->anneeRepo->new();
    //$form = $this->formFactory->create(type: AnneescolaireTypeForm::class, data: $anneescolaire);
    return $this->twig->render(name: "anneescolaire/test.html.twig", context: ["form" => $form]);
  }

}
