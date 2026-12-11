
(function ($) {
    'use strict';

    if (!$) return;

    let REGRAS = {
        nomePessoa: [
            ['obrigatorio', 'Este campo é obrigatório.'],
            ['minLen', 2, 'Mínimo de 2 caracteres.'],
            ['maxLen', 50, 'Máximo de 50 caracteres.'],
            ['soLetras', 'Use apenas letras, espaços e hífen.']
        ],
        apelido: [
            ['obrigatorio', 'Este campo é obrigatório.'],
            ['minLen', 2, 'Mínimo de 2 caracteres.'],
            ['maxLen', 50, 'Máximo de 50 caracteres.'],
            ['soLetras', 'Use apenas letras, espaços e hífen.']
        ],
        usernameLogin: [
            ['obrigatorio', 'Introduza o nome de utilizador.'],
            ['minLen', 3, 'Mínimo de 3 caracteres.'],
            ['maxLen', 30, 'Máximo de 30 caracteres.'],
            ['semEspacos', 'O nome de utilizador não pode conter espaços.']
        ],
        username: [
            ['obrigatorio', 'Este campo é obrigatório.'],
            ['minLen', 3, 'Mínimo de 3 caracteres.'],
            ['maxLen', 30, 'Máximo de 30 caracteres.'],
            ['username', 'Use letras, números, ponto ou underscore, sem espaços.']
        ],
        email: [
            ['obrigatorio', 'Este campo é obrigatório.'],
            ['maxLen', 100, 'Máximo de 100 caracteres.'],
            ['email', 'Introduza um email válido.']
        ],
        contacto: [
            ['obrigatorio', 'Este campo é obrigatório.'],
            ['telefoneMZ', 'O contacto deve ter 9 dígitos e começar por 82, 83, 84, 85, 86 ou 87.']
        ],
        bilhete: [
            ['obrigatorio', 'Este campo é obrigatório.'],
            ['biMZ', 'O BI deve ter 12 dígitos seguidos de 1 letra maiúscula.']
        ],
        continente: [
            ['obrigatorio', 'Este campo é obrigatório.'],
            ['minLen', 2, 'Mínimo de 2 caracteres.'],
            ['maxLen', 100, 'Máximo de 100 caracteres.'],
            ['regex', /^[\p{L}\s-]+$/u, 'Use apenas letras, espaços e hífen.']
        ],
        pais: [
            ['obrigatorio', 'Este campo é obrigatório.'],
            ['minLen', 2, 'Mínimo de 2 caracteres.'],
            ['maxLen', 100, 'Máximo de 100 caracteres.'],
            ['regex', /^[\p{L}\s'-]+$/u, 'Use apenas letras, espaços, hífen ou apóstrofo.']
        ],
        fabricante: [
            ['obrigatorio', 'Este campo é obrigatório.'],
            ['minLen', 2, 'Mínimo de 2 caracteres.'],
            ['maxLen', 100, 'Máximo de 100 caracteres.'],
            ['regex', /^[\p{L}\d\s.&-]+$/u, 'Use letras, números, espaços, ponto, hífen ou &.']
        ],
        marca: [
            ['obrigatorio', 'Este campo é obrigatório.'],
            ['minLen', 2, 'Mínimo de 2 caracteres.'],
            ['maxLen', 60, 'Máximo de 60 caracteres.']
        ],
        modelo: [
            ['obrigatorio', 'Este campo é obrigatório.'],
            ['minLen', 1, 'Mínimo de 1 carácter.'],
            ['maxLen', 60, 'Máximo de 60 caracteres.'],
            ['regex', /^[\p{L}\d\s.-]+$/u, 'Use letras, números, espaços, hífen ou ponto.']
        ],
        perfil: [
            ['obrigatorio', 'Este campo é obrigatório.'],
            ['minLen', 3, 'Mínimo de 3 caracteres.'],
            ['maxLen', 30, 'Máximo de 30 caracteres.'],
            ['regex', /^[\p{L}\s]+$/u, 'Use apenas letras e espaços.']
        ]
    };

    let css = [
        '.campo-invalido{border-color:var(--perigo,#C47B6D)!important;background-color:#FBEFEC!important;}',
        '.campo-invalido:focus{outline:0!important;box-shadow:0 0 0 3px rgba(196,123,109,.15)!important;}',
        '.campo-valido{border-color:var(--sucesso,#7A9E7E)!important;}',
        '.erro-campo{display:block;color:#8E4437;font-size:12.5px;line-height:1.35;margin-top:5px;opacity:1;}',
        '.mensagem-validacao-js{margin-bottom:14px;}',
        '.indicador-forca{font-size:12px;margin-top:5px;min-height:17px;}',
        '.indicador-forca.fraca{color:var(--perigo,#C47B6D)}.indicador-forca.media{color:var(--castanho,#A67C62)}.indicador-forca.forte{color:var(--sucesso,#7A9E7E)}'
    ].join('');
    $('<style id="estilos-validacao-js">').text(css).appendTo('head');

    let usaIcone = $('link[href*="font-awesome"],link[href*="fontawesome"],link[href*="font-awesome"]').length > 0 ||
        $('.fa, .fa-solid, .fas').length > 0;

    function textoValor($campo) {
        return $.trim(String($campo.val() == null ? '' : $campo.val()));
    }
    function executarRegra(tipo, valor, args, $campo, $form) {
        var n = valor.length;
        switch (tipo) {
            case 'obrigatorio': return valor !== '' ? '' : args[0];
            case 'minLen': return n >= args[0] ? '' : args[1];
            case 'maxLen': return n <= args[0] ? '' : args[1];
            case 'soLetras': return /^[\p{L}\s'-]+$/u.test(valor) ? '' : args[0];
            case 'email': return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(valor) ? '' : args[0];
            case 'telefoneMZ': return /^8[2-7]\d{7}$/.test(valor) ? '' : args[0];
            case 'biMZ': return /^\d{12}[A-Z]$/.test(valor) ? '' : args[0];
            case 'username': return /^[A-Za-z0-9._]{3,30}$/.test(valor) ? '' : args[0];
            case 'semEspacos': return !/\s/.test(valor) ? '' : args[0];
            case 'senhaForte': return /[A-Za-zÀ-ÿ]/.test(valor) && /\d/.test(valor) ? '' : args[0];
            case 'igualA':
                return valor === textoValor($form.find('[name="' + args[0] + '"]').first()) ? '' : args[1];
            case 'numeroPositivo': {
                var num = valor.replace(',', '.');
                return /^\d+(?:\.\d{1,2})?$/.test(num) && Number(num) > 0 && Number(num) <= 9999999.99 ? '' : args[0];
            }
            case 'anoValido': {
                var ano = Number(valor), actual = new Date().getFullYear();
                return /^\d{4}$/.test(valor) && ano >= 1990 && ano <= actual ? '' : 'O ano deve estar entre 1990 e ' + actual + '.';
            }
            case 'selectObrigatorio': return valor !== '' && valor !== '0' ? '' : args[0];
            case 'hexCor': return /^#[0-9A-Fa-f]{6}$/.test(valor) ? '' : args[0];
            case 'regex': return args[0].test(valor) ? '' : args[1];
        }
        return '';
    }

    function regrasDoCampo($campo, $form) {
        let name = $campo.attr('name') || '';
        let id = $campo.attr('id') || '';
        let $f = $form;
        let isLogin = $f.find('[name="senha"],#pw').length && !$f.find('[name="nome"],[name="apelido"]').length;
        let isUtilizador = $f.find('[name="apelido"]').length || $f.closest('.modal').length && $f.find('[name="username"]').length;
        let isEditarADM = $f.find('[name="codigoUsuario"]').length && $f.find('[name="apelido"]').length;

        if (name === 'q' || name === 'id' || name === 'codigoPerfil' && $campo.attr('type') === 'hidden') return [];
        if ($campo.is(':disabled,[readonly],:hidden') || $campo.attr('type') === 'hidden') return [];

        if (name === 'username') return isLogin ? REGRAS.usernameLogin : REGRAS.username;
        if (name === 'senha') return [['obrigatorio', isLogin ? 'Introduza a palavra-passe.' : 'Este campo é obrigatório.'], ['minLen', 6, 'Mínimo de 6 caracteres.']];
        if (name === 'senhaAntiga') return [['obrigatorio', 'Introduza a senha actual.']];
        if (name === 'senhaNova') return [['obrigatorio', 'Introduza a nova senha.'], ['minLen', 6, 'Mínimo de 6 caracteres.'], ['maxLen', 50, 'Máximo de 50 caracteres.'], ['senhaForte', 'A senha deve conter pelo menos uma letra e um número.'], ['diferente', 'A nova senha deve ser diferente da senha antiga.']];
        if (name === 'confirmarSenha') return [['obrigatorio', 'Confirme a nova senha.'], ['igualA', 'senhaNova', 'As senhas não coincidem.']];
        if (name === 'nome' && isUtilizador) return REGRAS.nomePessoa;
        if (name === 'apelido') return REGRAS.apelido;
        if (name === 'email') return REGRAS.email;
        if (name === 'contacto') return isEditarADM ? [['telefoneOpcional', '']] : REGRAS.contacto;
        if (name === 'bilhete') return isEditarADM ? [['biOpcional', '']] : REGRAS.bilhete;
        if (name === 'genero' && $campo.attr('type') === 'radio') return [['radioObrigatorio', 'Seleccione uma opção.']];
        if (name === 'estadoCivil' || name === 'codigoPerfil' || name === 'codigoContinente' || name === 'codigoPais' ||
            name === 'codigoFabricante' || name === 'codigoMarca' || name === 'codigoModelo' || name === 'codigoCor' || name === 'descricao' && $campo.is('select'))
            return [['selectObrigatorio', 'Seleccione uma opção.']];
        if (name === 'continente') return REGRAS.continente;
        if (name === 'pais') return REGRAS.pais;
        if (name === 'nome' && /cadastroDeFabricante|fabricante/i.test(location.pathname)) return REGRAS.fabricante;
        if (name === 'nome' && /CadastroDeMarca/i.test(location.pathname)) return REGRAS.marca;
        if (name === 'nome' && /cadastroDeModelo/i.test(location.pathname)) return REGRAS.modelo;
        if (name === 'nome' && /cadastroDePerfil/i.test(location.pathname)) return REGRAS.perfil;
        if (name === 'corHex' || id === 'corHex') return [['obrigatorio', 'Escolha uma cor.'], ['hexCor', 'Introduza uma cor hexadecimal válida (#RRGGBB).']];
        if (name === 'preco') return [['obrigatorio', 'Introduza o preço.'], ['numeroPositivo', 'O preço deve ser superior a zero e ter no máximo 2 casas decimais.']];
        if (name === 'anoDeFabrico') return [['obrigatorio', 'Introduza o ano de fabrico.'], ['anoValido']];
        return [];
    }

    function campoMensagem($campo) {
        let $wrapper = $campo.closest('.input-wrapper');
        if ($wrapper.length) return $wrapper;
        if ($campo.attr('type') === 'radio' || $campo.attr('type') === 'checkbox') {
            var $grupo = $campo.closest('.opcoes,.grupo-permissoes,.permissoes-container');
            if ($grupo.length) return $grupo;
        }
        return $campo;
    }

    function mostrarErro($campo, mensagem) {
        let id = $campo.attr('id') || ('campo-' + Math.random().toString(36).slice(2));
        let erroId = 'erro-' + id.replace(/[^A-Za-z0-9_-]/g, '-') + '-' + ($campo.attr('name') || '').replace(/[^A-Za-z0-9_-]/g, '-');
        let $alvo = campoMensagem($campo);
        let $erro = $alvo.parent().children('#' + erroId);
        if (!$erro.length) {
            $erro = $('<small>', { 'class': 'erro-campo', id: erroId }).hide();
            $alvo.after($erro);
        }
        $erro.html((usaIcone ? '<i class="fa fa-circle-exclamation" aria-hidden="true"></i> ' : '') + $('<div>').text(mensagem).html()).stop(true, true).slideDown(160);
        $campo.addClass('campo-invalido').removeClass('campo-valido').attr({ 'aria-invalid': 'true', 'aria-describedby': erroId });
    }
    function limparErro($campo, valido) {
        let id = $campo.attr('id') || '';
        let sufixo = ($campo.attr('name') || '').replace(/[^A-Za-z0-9_-]/g, '-');
        let $erros = $campo.parent().children('.erro-campo');
        if ($campo.closest('.input-wrapper').length) $erros = $campo.closest('.input-wrapper').parent().children('.erro-campo');
        $erros.stop(true, true).slideUp(150, function () { $(this).remove(); });
        $campo.removeClass('campo-invalido').removeAttr('aria-invalid aria-describedby');
        if (valido && $campo.data('validacao-tocado')) $campo.addClass('campo-valido');
        else $campo.removeClass('campo-valido');
    }

    function validarCampo($campo, $form) {
        let regras = regrasDoCampo($campo, $form);
        if (!regras.length) return true;
        let valor = textoValor($campo), erro = '';
        // Campos opcionais do modal ADM só são validados quando preenchidos.
        if ((regras[0][0] === 'telefoneOpcional' || regras[0][0] === 'biOpcional') && valor === '') {
            limparErro($campo, true); return true;
        }
        for (let i = 0; i < regras.length; i++) {
            let regra = regras[i], tipo = regra[0];
            if (tipo === 'diferente') {
                if (valor === textoValor($form.find('[name="senhaAntiga"]').first())) erro = regra[1];
            } else if (tipo === 'telefoneOpcional') {
                if (!/^8[2-7]\d{7}$/.test(valor)) erro = 'O contacto deve ter 9 dígitos e começar por 82, 83, 84, 85, 86 ou 87.';
            } else if (tipo === 'biOpcional') {
                if (!/^\d{12}[A-Z]$/.test(valor)) erro = 'O BI deve ter 12 dígitos seguidos de 1 letra maiúscula.';
            } else if (tipo === 'radioObrigatorio') {
                if (!$form.find('[name="' + $campo.attr('name') + '"]:checked').length) erro = regra[1];
            } else {
                erro = executarRegra(tipo, valor, regra.slice(1), $campo, $form);
            }
            if (erro) break;
        }
        if (erro) { mostrarErro($campo, erro); return false; }
        limparErro($campo, true);
        return true;
    }

    /* -------------------- 3. Regras especiais por formulário -------------------- */
    function formularioValidavel($form) {
        if (($form.attr('method') || 'get').toLowerCase() === 'get') return false;
        if ($form.find('[name="q"]').length) return false;
        if (!$form.find('input:not([type="hidden"]),select,textarea').length) return false;
        return $form.find('[name="nome"],[name="continente"],[name="pais"],[name="codigoFabricante"],[name="codigoMarca"],[name="codigoPais"],[name="codigoContinente"],[name="corHex"],[name="senha"],[name="senhaAntiga"],[name="username"],[name="nomeCriar"],[name="preco"],[name="permissoes[]"]').length > 0;
    }
    function validarPermissoes($form) {
        let $checks = $form.find('input[type="checkbox"][name="permissoes[]"]');
        if (!$checks.length) return true;
        let $titulo = $form.find('.permissoes-titulo').first();
        if (!$titulo.length) $titulo = $checks.first().closest('.grupo-permissoes,.permissoes-container,fieldset');
        if (!$titulo.length) $titulo = $checks.first().parent().parent();
        let $msg = $form.find('.erro-permissoes').first();
        if (!$checks.filter(':checked').length) {
            if (!$msg.length) $msg = $('<small class="erro-campo erro-permissoes">Seleccione pelo menos uma permissão.</small>').insertAfter($titulo);
            $msg.stop(true, true).slideDown(160);
            return false;
        }
        $msg.stop(true, true).slideUp(150, function () { $(this).remove(); });
        return true;
    }
    function validarCorConfirmada($form) {
        let ok = true;
        if ($form.find('[name="corHex"]').length && $form.find('[name="descricao"]').length) {
            let $desc = $form.find('[name="descricao"]').first();
            if (!textoValor($desc)) {
                mostrarErro($desc, 'Confirme a cor antes de guardar.');
                ok = false;
            }
        }
        if ($form.find('#editHex').length && !$form.find('#editDescricao').val()) {
            mostrarErro($form.find('#editDescricao'), 'Confirme a cor antes de guardar.');
            ok = false;
        }
        return ok;
    }
    function validarFormulario($form) {
        let valido = true, $primeiro = $();
        $form.find('input,select,textarea').each(function () {
            let $c = $(this);
            if ($c.is(':disabled,[readonly],:hidden') || $c.attr('type') === 'hidden' || $c.attr('name') === 'q') return;
            if ($c.attr('name') === 'genero' && $c.attr('type') === 'radio') {
                if (!$form.find('[name="genero"]:checked').length) {
                    mostrarErro($c, 'Seleccione uma opção.');
                    if (!$primeiro.length) $primeiro = $c;
                    valido = false;
                } else limparErro($c, true);
                return;
            }
            if (!validarCampo($c, $form)) {
                valido = false;
                if (!$primeiro.length) $primeiro = $c;
            }
        });
        if (!validarPermissoes($form)) { valido = false; if (!$primeiro.length) $primeiro = $form.find('[name="permissoes[]"]').first(); }
        if (!validarCorConfirmada($form)) { valido = false; if (!$primeiro.length) $primeiro = $form.find('#descricao,#editDescricao').first(); }
        $form.find('.mensagem-validacao-js').remove();
        if (!valido) {
            $('<div class="alert alert-danger mensagem-validacao-js" role="alert">Corrija os campos assinalados antes de continuar.</div>').prependTo($form).hide().slideDown(170);
            if ($primeiro.length) $primeiro.trigger('focus');
        }
        return valido;
    }

    /* -------------------- 4. Inicialização e eventos delegados -------------------- */
    $(function () {
        $('form').each(function () {
            let $f = $(this);
            if (formularioValidavel($f)) $f.attr('novalidate', 'novalidate');
        });

        // A pesquisa não é bloqueada; apenas normaliza e limita o termo.
        $(document).on('input', 'input[name="q"]', function () {
            if (this.value.length > 100) this.value = this.value.slice(0, 100);
        });
        $(document).on('blur', 'input[name="q"]', function () {
            this.value = $.trim(this.value).slice(0, 100);
        });

        // Contacto: apenas dígitos e máximo de nove caracteres.
        $(document).on('input', 'input[name="contacto"]', function () {
            this.value = this.value.replace(/\D/g, '').slice(0, 9);
        });
        // BI: letras em maiúsculas e apenas 12 dígitos + letra final.
        $(document).on('input', 'input[name="bilhete"]', function () {
            let v = this.value.toUpperCase().replace(/[^0-9A-Z]/g, '');
            this.value = v.slice(0, 13);
        });

        // O filtro dependente de continente não deve ser validado nem interceptado.
        $(document).on('blur', 'form input,form select,form textarea', function () {
            let $c = $(this), $f = $c.closest('form');
            if (!formularioValidavel($f) || $c.is(':disabled,[readonly]') || $c.attr('type') === 'hidden' || $c.attr('name') === 'q') return;
            if ($c.is('select') && $c.attr('onchange') && $c.attr('name') === 'codigoContinente') return;
            $c.data('validacao-tocado', true);
            validarCampo($c, $f);
        });
        $(document).on('input change', 'form input,form select,form textarea', function () {
            let $c = $(this), $f = $c.closest('form');
            if (!formularioValidavel($f) || !$c.data('validacao-tocado')) return;
            if ($c.attr('name') === 'senhaNova') {
                validarCampo($c, $f);
                let $confirm = $f.find('[name="confirmarSenha"]');
                if ($confirm.length && $confirm.data('validacao-tocado')) validarCampo($confirm, $f);
                actualizarForca($c);
                return;
            }
            if ($c.attr('name') === 'corHex') {
                validarCampo($c, $f);
                return;
            }
            validarCampo($c, $f);
        });
        $(document).on('submit', 'form', function (e) {
            let $f = $(this);
            if (!formularioValidavel($f)) return;
            if (!validarFormulario($f)) e.preventDefault();
            // Se for válido, o submit nativo prossegue e preserva o botão name/value.
        });
        $(document).on('reset', 'form', function () {
            let $f = $(this);
            setTimeout(function () {
                $f.find('.campo-invalido,.campo-valido').removeClass('campo-invalido campo-valido').removeAttr('aria-invalid aria-describedby').removeData('validacao-tocado');
                $f.find('.erro-campo,.mensagem-validacao-js,.erro-permissoes').stop(true, true).slideUp(150, function () { $(this).remove(); });
                $f.find('.indicador-forca').text('').removeClass('fraca media forte');
            }, 0);
        });

        // Indicador de força da senha nova.
        $('form').has('[name="senhaNova"]').each(function () {
            let $s = $(this).find('[name="senhaNova"]').first();
            $('<small class="indicador-forca" aria-live="polite"></small>').insertAfter(campoMensagem($s));
        });
    });

    function actualizarForca($campo) {
        let v = textoValor($campo), pontos = 0;
        if (v.length >= 6) pontos++;
        if (/[A-Za-zÀ-ÿ]/.test(v)) pontos++;
        if (/\d/.test(v)) pontos++;
        if (/[^A-Za-zÀ-ÿ0-9]/.test(v)) pontos++;
        let nivel = pontos <= 1 ? 'fraca' : (pontos <= 3 ? 'media' : 'forte');
        let rotulo = pontos <= 1 ? 'Força: fraca' : (pontos <= 3 ? 'Força: média' : 'Força: forte');
        let $ind = $campo.closest('form').find('.indicador-forca').first();
        $ind.removeClass('fraca media forte').addClass(nivel).text(v ? rotulo : '');
    }
})(window.jQuery);
