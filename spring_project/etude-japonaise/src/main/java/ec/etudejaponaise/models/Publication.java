package ec.etudejaponaise.models;

import java.io.Serializable;

import javax.persistence.Entity;
import javax.persistence.GeneratedValue;
import javax.persistence.GenerationType;
import javax.persistence.Id;
import javax.validation.constraints.NotBlank;
import javax.validation.constraints.Size;

import org.hibernate.validator.constraints.ISBN;

import lombok.AllArgsConstructor;
import lombok.Data;
import lombok.NoArgsConstructor;

@Data
@NoArgsConstructor
@AllArgsConstructor
@Entity
public class Publication implements Serializable {

	private static final long serialVersionUID = 1L;
	
	@Id @GeneratedValue(strategy = GenerationType.IDENTITY)
	private Long id;
	
	// TODO Ajouter des valeurs par défaut (dans model ou service ?)
	private String author;

	@NotBlank
	private String title;
	private String subtitle;
	
	private String publisher;
	private String year;	
	
	@ISBN //@Size(min = 12, max = 16) 
	private String isbn;
	
	@NotBlank @Size(min = 50)
	private String summary;
	private String picture;
	private String pictureName;
	private String link;
	private String infoComp;
	private int customPosition; // TODO gérer un ordre d'affichage personnalisable par l'admin
}
