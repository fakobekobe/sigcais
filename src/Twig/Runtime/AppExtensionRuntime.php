<?php

namespace App\Twig\Runtime;

use Twig\Extension\RuntimeExtensionInterface;
//use Symfony\Component\Form\FormView;

class AppExtensionRuntime implements RuntimeExtensionInterface
{
    public function __construct()
    {
        // Inject dependencies if needed
    }

    public function app_modal_btn(string $nomModal) : string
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
                                <form action="" method="post" id="formajouter">
                                      <div class="form-row mb-3">
                                          <input type="text" class="form-control" name="nom" id="nomajouter" placeholder="Nom" autocomplete="off" required>
                                          <div class="invalid-feedback" id="invalidnomajouter">
                                          </div>
                                      </div>
                                  </form> 
                                {{form_start(form)}}
                                    {{form_widget(form)}}                  
                                {{form_end(form)}}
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
}
