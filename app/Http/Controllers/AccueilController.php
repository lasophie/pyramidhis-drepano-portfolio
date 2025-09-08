<?php

namespace App\Http\Controllers;

use App\Models\Motif;
use App\Models\ParametrableTable\ListeDiagnostic;
use App\Models\Personne;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use DataTables;

class AccueilController extends Controller
{
    /**
     * Rediriger selon le type d'utilisateur
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->type == 1) {
            return redirect()->route('dossiers.index');
        } elseif ($user->type == 2) {
            return redirect()->route('consultations.index');
        } elseif ($user->type == 3) {
            return redirect()->route('accueil.show');
        }

        return redirect()->route('auth.login')->with('error', 'Aucun profil d�fini pour cet utilisateur.');
    }

    /**
     * Affiche l'interface d'authentification
     */
    public function login()
    {
        return view('auth.login');
    }

    /**
     * Vérifier les informations de connexion
     */
    public function check(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'min:8', 'max:12'],
        ]);

        if (Auth::attempt($request->only('email', 'password'), $request->filled('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('accueil.index'));
        }

        return back()->with('echec', 'Login ou mot de passe incorrect !');
    }

    /**
     * Afficher le formulaire d'inscription (admin uniquement)
     */
    public function register()
    {
        return view('auth.register');
    }

    /**
     * Enregistrer un nouvel utilisateur
     */
    public function save(Request $request)
    {
        $request->validate([
            'prenom' => ['required', 'min:3'],
            'nom' => ['required', 'min:2'],
            'telephone_personnel' => ['required', 'min:9'],
            'telephone_secondaire' => ['nullable', 'min:9'],
            'sexe' => ['required', 'in:1,2'],
            'email' => ['required', 'string', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', 'min:8', 'max:12'],
            'type' => ['required', 'in:1,2,3'],
        ], [
            'prenom.min' => 'Le prénom doit faire au moins :min caractères.',
            'nom.min' => 'Le nom doit faire au moins :min caractères.',
            'telephone_personnel.min' => 'Le numéro de téléphone doit faire au moins :min chiffres.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'password.min' => 'Pour des raisons de sécurité, le mot de passe doit faire :min caractères.',
            'password_confirmation.same' => 'La confirmation doit correspondre au mot de passe.',
        ]);

        DB::beginTransaction();

        try {
            $personne = Personne::create([
                'nom' => $request->nom,
                'prenom' => $request->prenom,
                'telephone_personnel' => $request->telephone_personnel,
                'telephone_secondaire' => $request->telephone_secondaire,
                'sexe' => $request->sexe,
            ]);

            User::create([
                'name' => $request->prenom . ' ' . $request->nom,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'type' => $request->type,
                'sexe' => $request->sexe,
                'personne_id' => $personne->id,
            ]);

            DB::commit();

            return back()->with('success', 'Le nouvel utilisateur a été créé avec succès !');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('echec', 'Une erreur est survenue lors de la création de l\'utilisateur.');
        }

        // // Créer une personne
        // $personne = Personne::create([
        //     'nom' => $request->nom,
        //     'prenom' => $request->prenom,
        //     'telephone_personnel' => $request->telephone_personnel,
        //     'telephone_secondaire' => $request->telephone_secondaire,
        //     'sexe' => $request->sexe,
        // ]);

        // // Créer un utilisateur
        // User::create([
        //     'name' => $request->prenom . ' ' . $request->nom,
        //     'email' => $request->email,
        //     'password' => Hash::make($request->password),
        //     'type' => $request->type,
        //     'sexe' => $request->sexe,
        //     'personne_id' => $personne->id,
        // ]);

        // return back()->with('success', 'Le nouveau utilisateur est créé avec succès !');
    }

    /**
     * Afficher la liste des utilisateurs
     */

    public function show(Request $request)
    {
        if ($request->ajax()) {
            $users = User::with('personne')->whereIn('type', [1, 2])->get();

            return DataTables::of($users)
                ->addIndexColumn()
                ->addColumn('nom', function ($user) {
                    $nom = mb_convert_encoding($user->personne->nom, 'UTF-8', 'UTF-8');
                    return '<div class="col-nom">' . htmlspecialchars($nom) . '</div>';
                })
                ->addColumn('prenom', function ($user) {
                    $prenom = mb_convert_encoding($user->personne->prenom, 'UTF-8', 'UTF-8');
                    return '<div class="col-prenom">' . htmlspecialchars($prenom) . '</div>';
                })
                ->addColumn('telephone_personnel', function ($user) {
                    $telephone = mb_convert_encoding($user->personne->telephone_personnel ?? '', 'UTF-8', 'UTF-8');
                    return  htmlspecialchars($telephone);
                })->addColumn('email', function ($user) {
                    $email = mb_convert_encoding($user->email ?? '', 'UTF-8', 'UTF-8');
                    return  htmlspecialchars($email);
                })
                ->addColumn('type', function ($user) {
                    $type = ($user->type == 1) ? 'Secrétaire' : 'Médecin';
                    $type = mb_convert_encoding($type, 'UTF-8', 'UTF-8');
                    return '<div class="col-prenom">' . htmlspecialchars($type) . '</div>';
                })
                ->addColumn('action', function ($user) {
                    $userData = [
                        'id' => $user->id,
                        'prenom' => mb_convert_encoding($user->personne->prenom ?? '', 'UTF-8', 'UTF-8'),
                        'nom' => mb_convert_encoding($user->personne->nom ?? '', 'UTF-8', 'UTF-8'),
                        'telephone_personnel' => mb_convert_encoding($user->personne->telephone_personnel ?? '', 'UTF-8', 'UTF-8'),
                        'telephone_secondaire' => mb_convert_encoding($user->personne->telephone_secondaire ?? '', 'UTF-8', 'UTF-8'),
                        'sexe' => $user->personne->sexe ?? null,
                        'type' => $user->type,
                        'email' => mb_convert_encoding($user->email ?? '', 'UTF-8', 'UTF-8'),
                        'login' => mb_convert_encoding($user->email ?? '', 'UTF-8', 'UTF-8'),
                        'enregistrement' => $user->created_at ? $user->created_at->toDateTimeString() : '',
                        'derniere_modif' => $user->updated_at ? $user->updated_at->toDateTimeString() : ''
                    ];
                    $encodedUser = json_encode($userData, JSON_THROW_ON_ERROR);
                    $btn = '<div>';
                    $btn .= "<button type='button' class='btn btn-success btn-sm' onclick='detail(" . $encodedUser . ")' data-toggle='tooltip' data-placement='top' title='Détail' style='margin-right: 5px;'><i class='far fa-eye'></i></button>";
                    $btn .= '<a href="' . route('accueil.modifier', $user->id) . '"><button type="button" class="btn btn-warning btn-sm" title="Modifier" style="margin-right: 5px;"><i class="far fa-edit"></i></button></a>';
                    $btn .= '</div>';
                    return $btn;
                })

                // ->addColumn('action', function ($user) {
                //     $btn = '<div>';
                //     $btn .= "<button type='button' class='btn btn-success btn-sm' onclick='detail(" . json_encode($user) . ")' data-toggle='tooltip' data-placement='top' title='Détail' style='margin-right: 5px;'><i class='far fa-eye'></i></button>";
                //     //$btn .= '<button type="button" class="btn btn-success btn-sm" onclick="detail(' . json_encode($user, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) . ')" data-toggle="tooltip" data-placement="top" title="Détail" style="margin-right: 5px;"><i class="far fa-eye"></i></button>';
                //     $btn .= '<a href="' . route('accueil.modifier', $user->id) . '"><button type="button" class="btn btn-warning btn-sm" title="Modifier" style="margin-right: 5px;"><i class="far fa-edit"></i></button></a>';
                //     $btn .= '</div>';
                //     return $btn;
                // })
                ->rawColumns(['nom', 'prenom', 'telephone_personnel', 'type', 'email', 'action'])
                ->make(true);
        }

        return view('accueil.show');
    }

    /**
     * Afficher le formulaire de modification d'un utilisateur
     */
    public function modifier($id)
    {
        $user = User::with('personne')->findOrFail($id);
        //return view('accueil.modifier', compact('user'));
        return view('accueil.modifier', ['utilisateur' => $user]);
    }

    /**
     * Mettre à jour l'état civil d'un utilisateur
     */
    public function saveEditEtatCivilUser(Request $request)
    {
        $request->validate([
            'personne_id' => ['required', 'exists:personnes,id'],
            'prenom' => ['required', 'min:3'],
            'nom' => ['required', 'min:2'],
            'telephone_personnel' => ['required', 'min:9'],
            'telephone_secondaire' => ['nullable', 'min:9'],
            'sexe' => ['required', 'in:1,2'],
        ], [
            'prenom.min' => 'Le pr�nom doit faire au moins :min caract�res.',
            'nom.min' => 'Le nom doit faire au moins :min caract�res.',
            'telephone_personnel.min' => 'Le num�ro de t�l�phone doit faire au moins :min chiffres.',
        ]);

        $personne = Personne::findOrFail($request->personne_id);
        $personne->update([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'telephone_personnel' => $request->telephone_personnel,
            'telephone_secondaire' => $request->telephone_secondaire,
            'sexe' => $request->sexe,
        ]);

        $user = User::where('personne_id', $personne->id)->first();
        $user->update([
            'name' => $request->prenom . ' ' . $request->nom,
            'sexe' => $request->sexe,
        ]);

        return back()->with('success-1', 'Les données sont mises à jour avec succès !');
    }

    /**
     * Mettre à jour les informations d'authentification
     */
    public function saveEditAuthUser(Request $request)
    {
        $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'email' => ['required', 'string', 'max:255', 'unique:users,email,' . $request->user_id],
            'password' => ['nullable', 'confirmed', 'min:8', 'max:12'],
            'type' => ['required', 'in:1,2,3'],
            'prenom_copy' => ['required'],
            'nom_copy' => ['required'],
        ], [
            'email.unique' => 'Cet email est déjà utilisé.',
            'password.min' => 'Pour des raisons de sécurité, le mot de passe doit faire :min caractères.',
            'password_confirmation.same' => 'La confirmation doit correspondre au mot de passe.',
        ]);

        $user = User::findOrFail($request->user_id);
        $user->update([
            'email' => $request->email,
            'password' => $request->password ? Hash::make($request->password) : $user->password,
            'type' => $request->type,
            'name' => $request->prenom_copy . ' ' . $request->nom_copy,
        ]);

        return back()->with('success-2', 'Les données sont mises à jour avec succès !');
    }
    public function ajouterElementTable(Request $request)
    {
        $request->validate([
            'table' => 'required|string|in:motifs,liste_diagnostics',
            'id' => 'required|integer|in:1,2',
            'newElement' => 'required|string|max:255'
        ]);

        $table = $request->input('table');
        $id = $request->input('id');
        $designation = ucfirst(strtolower($request->input('newElement')));

        $element = match ($id) {
            1 => new Motif(),
            2 => new ListeDiagnostic(),
            default => null,
        };

        if (!$element || !method_exists(auth()->user(), $table)) {
            return response()->json(['success' => false, 'message' => 'Erreur lors de la création.'], 400);
        }

        $element->designation = $designation;
        auth()->user()->$table()->save($element);

        return response()->json([
            'success' => true,
            'message' => 'Élément ajouté avec succès.',
            'data' => $element,
        ]);
    }

    // public function ajouterElementTable(Request $request, $id)
    // {
    //     $donnees = $request->all();
    //     $table = $donnees['table'];
    //     $id = $donnees['id'];
    //     $designation =  array_key_exists('newElement', $donnees)?$donnees['newElement']:null;

    //     if($designation){
    //         $element = match ($id) {
    //             1 => new Motif(),
    //             2 => new ListeDiagnostic(),
    //             default => null,
    //         };
    //         if (!$element) {
    //             return response()->json(['success' => false, 'message' => 'Type inconnu.'], 400);
    //         }
    //         $element->designation = ucfirst(strtolower($designation)); //Mettre la première lettre en majuscule et le reste en minuscule
    //         auth()->user()->$table()->save($element);
    //     }

    //     return response()->json([
    //         'success' => true,
    //         'data' => $donnees,
    //     ]);
    // }

    public function listeTables(Request $request, $id)
    {
        if ($request->ajax()) {
            $donnees = $request->all();

            if (!isset($donnees['table'])) {
                return response()->json(['error' => 'Paramètre table manquant'], 400);
            }

            $table = $donnees['table'];

            if (!method_exists(auth()->user(), $table)) {
                return response()->json(['error' => 'Relation non définie pour : ' . $table], 400);
            }

            $listeDonnees = auth()->user()->$table()
                ->where(function ($query) {
                    $query->where('user_id', '!=', null);
                })
                ->orderBy('id', 'DESC')
                ->get();

            return Datatables::of($listeDonnees)
                ->addIndexColumn()
                ->addColumn('designation', function ($row) {
                    return '<div>' . $row->designation . '</div>';
                })
                ->addColumn('action', function ($row) {
                    $btn  = "<div>";
                    $btn .= "<button type='button' class='btn btn-warning btn-sm' onclick='modifierElement(" . json_encode($row) . ")' data-toggle='tooltip' title='Modifier l’élément' style='margin-right: 5px;'><i class='fas fa-pencil-alt'></i></button>";
                    $btn .= "</div>";
                    return $btn;
                })
                ->rawColumns(['designation', 'action'])
                ->make(true);
        }

        return view('parametrage.listeTables');
    }
}
